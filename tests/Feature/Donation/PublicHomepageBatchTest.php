<?php

namespace Tests\Feature\Donation;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\HelpApplication;
use App\Services\PublicHomepageBatchQuery;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\Cursor;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicHomepageBatchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->freezeTime();
        config(['app.debug' => true, 'donations.driver' => 'sandbox']);
    }

    private function batchGet(string $url)
    {
        return $this->get($url, ['Accept' => 'application/json']);
    }

    private function keys(string $html): array
    {
        if (trim($html) === '') {
            return [];
        }
        $dom = new DOMDocument;
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        $keys = [];
        foreach ((new DOMXPath($dom))->query('//*[@data-carousel-key]') as $card) {
            $keys[] = $card->getAttribute('data-carousel-key');
        }

        return $keys;
    }

    private function headers($response): void
    {
        $response->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('Pragma', 'no-cache')->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    private function categories(int $count): array
    {
        $records = [];
        for ($i = 0; $i < $count; $i++) {
            $category = Category::factory()->create(['display_order' => intdiv($i, 4), 'name_en' => 'Group '.($i % 2), 'name_ar' => 'Arabic group '.($count - $i), 'slug' => 'category-'.$i]);
            Campaign::factory()->active()->create(['category_id' => $category->id]);
            $records[] = $category;
        }
        usort($records, fn ($a, $b) => ($a->display_order <=> $b->display_order) ?: strcmp($a->name_en, $b->name_en) ?: ($a->id <=> $b->id));

        return $records;
    }

    private function campaigns(int $count): array
    {
        $category = Category::factory()->create();
        $application = HelpApplication::factory()->create(['private_story' => 'PRIVATE APPLICATION SECRET', 'decision_note' => 'PRIVATE DECISION SECRET']);
        $records = [];
        for ($i = 0; $i < $count; $i++) {
            $records[] = Campaign::factory()->active()->create([
                'category_id' => $category->id, 'help_application_id' => $i === 0 ? $application->id : null,
                'slug' => 'campaign-'.$i, 'priority' => intdiv($count - $i, 3),
                'published_at' => now()->subMinutes($i % 3),
                'title_en' => 'English fixture '.$i, 'title_ar' => 'Arabic fixture '.$i,
                'target_amount' => '100.00', 'raised_amount' => '25.00',
            ]);
        }
        usort($records, fn ($a, $b) => ($b->priority <=> $a->priority) ?: ($b->published_at <=> $a->published_at) ?: ($a->id <=> $b->id));

        return $records;
    }

    public function test_initial_batches_are_bounded_and_native_query_cursors_cannot_override_them(): void
    {
        $categories = $this->categories(10);
        $campaigns = $this->campaigns(25);
        foreach (['en', 'ar'] as $locale) {
            $native = new Cursor(['display_order' => 999, 'name_en' => 'z', 'id' => 999]);
            $response = $this->get('/'.$locale.'?cursor='.$native->encode())->assertOk();
            $this->assertCount(8, $response->viewData('categories'));
            $this->assertCount(20, $response->viewData('cases'));
            foreach (array_slice($categories, 8) as $category) {
                $response->assertDontSee('data-carousel-key="'.$category->slug.'"', false);
            }
            foreach (array_slice($campaigns, 20) as $campaign) {
                $response->assertDontSee($campaign->{'title_'.$locale});
            }
            $response->assertDontSee('PRIVATE APPLICATION SECRET')->assertDontSee('PRIVATE DECISION SECRET');
            $this->assertNotNull($response->viewData('categoryCursor'));
            $this->assertNotNull($response->viewData('campaignCursor'));
        }
    }

    #[DataProvider('batchKinds')]
    public function test_guest_cursor_traversal_replay_and_final_partial_batches(string $kind, int $size, int $total): void
    {
        $records = $this->{$kind}($total);
        $expected = array_column($records, 'slug');
        foreach (['en', 'ar'] as $locale) {
            $home = $this->get('/'.$locale)->assertOk();
            $collection = $home->viewData($kind === 'categories' ? 'categories' : 'cases');
            $this->assertSame(array_slice($expected, 0, $size), $collection->pluck('slug')->all());
            $cursor = $home->viewData($kind === 'categories' ? 'categoryCursor' : 'campaignCursor');
            $seen = $collection->pluck('slug')->all();
            $offset = $size;
            while ($cursor !== null) {
                $url = route('home.'.$kind.'.batch', ['locale' => $locale, 'cursor' => $cursor]);
                $response = $this->batchGet($url)->assertOk()->assertJsonStructure(['html', 'next_cursor', 'has_more']);
                $this->headers($response);
                $keys = $this->keys($response->json('html'));
                $this->assertSame(array_slice($expected, $offset, $size), $keys);
                $this->assertSame([], array_intersect($seen, $keys));
                // GET continuation tokens are replayable, not consumed or written to the database.
                $this->batchGet($url)->assertOk()->assertJsonPath('html', $response->json('html'));
                $seen = [...$seen, ...$keys];
                $cursor = $response->json('next_cursor');
                $this->assertSame($cursor !== null, $response->json('has_more'));
                $offset += $size;
                foreach (['PRIVATE APPLICATION SECRET', 'PRIVATE DECISION SECRET', 'image_path', 'help_application_id'] as $private) {
                    $response->assertDontSee($private);
                }
                if ($kind === 'campaigns') {
                    $html = $response->json('html');
                    $this->assertStringContainsString('25.00', $html);
                    $this->assertStringNotContainsString('100.00', $html);
                    $this->assertStringContainsString('75.00', $html);
                    $this->assertStringContainsString('class="compact-finances"', $html);
                    $this->assertStringNotContainsString('class="case-amounts"', $html);
                    foreach ($records as $record) {
                        if (in_array($record->slug, $keys, true)) {
                            $this->assertStringNotContainsString(e($record->{'summary_'.$locale}), $html);
                        }
                    }
                    $this->assertStringContainsString('aria-valuenow="25"', $html);
                    $this->assertStringContainsString('/'.$locale.'/cases/'.$keys[0].'/image', $html);
                    $this->assertStringNotContainsString($locale === 'ar' ? 'English fixture' : 'Arabic fixture', $html);
                } else {
                    $this->assertStringContainsString('/'.$locale.'/categories/'.$keys[0].'/image', $response->json('html'));
                    $this->assertStringContainsString('this.onerror=null; this.hidden=true;', $response->json('html'));
                }
            }
            $this->assertSame($expected, $seen);
            $this->assertCount($total, array_unique($seen));
        }
    }

    public static function batchKinds(): array
    {
        return ['categories' => ['categories', 8, 18], 'ten categories' => ['categories', 8, 10], 'campaigns' => ['campaigns', 20, 45]];
    }

    public function test_cursor_is_opaque_authenticated_locale_and_kind_bound_and_strictly_validated(): void
    {
        $this->categories(10);
        $this->campaigns(22);
        $home = $this->get('/en')->assertOk();
        $token = $home->viewData('categoryCursor');
        $backwards = json_decode(Crypt::decryptString($token), true);
        $backwards['parameters']['_pointsToNextItems'] = false;
        $backwards = Crypt::encryptString(json_encode($backwards));
        $badParameters = Crypt::encryptString(json_encode(['version' => 1, 'kind' => 'categories', 'locale' => 'en', 'parameters' => ['id' => '../secret']]));
        $url = route('home.categories.batch', ['locale' => 'en']);
        foreach ([[], ['cursor' => null], ['cursor' => 'garbage'], ['cursor' => ['nested']], ['cursor' => str_repeat('a', 4097)],
            ['cursor' => $token.'tampered'], ['cursor' => $badParameters], ['cursor' => $backwards], ['cursor' => $token, 'sort' => 'id'],
            ['cursor' => $token, 'path' => '../private'], ['cursor' => $token, 'status' => 'draft']] as $query) {
            $response = $this->batchGet($url.'?'.http_build_query($query))->assertStatus(422)
                ->assertExactJson(['message' => 'Homepage content is unavailable.']);
            $this->headers($response);
        }
        $this->batchGet(route('home.categories.batch', ['locale' => 'ar', 'cursor' => $token]))->assertStatus(422);
        $this->batchGet(route('home.campaigns.batch', ['locale' => 'en', 'cursor' => $token]))->assertStatus(422);
        $this->batchGet('/fr/home/categories?cursor='.$token)->assertNotFound();
        $response = $this->call('GET', '/en/home/categories', ['cursor' => $token], [], [], ['CONTENT_TYPE' => 'application/json'], '{"sort":"id"}')
            ->assertStatus(422)->assertExactJson(['message' => 'Homepage content is unavailable.']);
        $this->headers($response);
    }

    public function test_cursor_ignores_new_records_before_boundary_and_does_not_require_boundary_row(): void
    {
        $records = $this->categories(18);
        $home = $this->get('/en')->assertOk();
        $token = $home->viewData('categoryCursor');
        $records[7]->delete();
        $inserted = Category::factory()->create(['display_order' => 0, 'name_en' => 'Ahead']);
        Campaign::factory()->active()->create(['category_id' => $inserted->id]);
        $response = $this->batchGet(route('home.categories.batch', ['locale' => 'en', 'cursor' => $token]))->assertOk();
        $this->assertSame(array_column(array_slice($records, 8, 8), 'slug'), $this->keys($response->json('html')));
        foreach (array_slice($records, 8) as $record) {
            $record->delete();
        }
        $response = $this->batchGet(route('home.categories.batch', ['locale' => 'en', 'cursor' => $token]))->assertOk();
        $this->assertSame([], $this->keys($response->json('html')));
        $response->assertJsonPath('next_cursor', null)->assertJsonPath('has_more', false);
    }

    public function test_batch_queries_are_bounded_read_only_and_do_not_load_private_fields(): void
    {
        $this->campaigns(45);
        $home = $this->get('/en')->assertOk();
        $token = $home->viewData('campaignCursor');
        foreach ([20, 5] as $count) {
            DB::enableQueryLog();
            DB::flushQueryLog();
            $response = $this->batchGet(route('home.campaigns.batch', ['locale' => 'en', 'cursor' => $token]))->assertOk();
            $queries = DB::getQueryLog();
            DB::disableQueryLog();
            $this->assertCount(2, $queries); // One Campaign query and one eager-loaded Category query.
            $this->assertCount($count, $this->keys($response->json('html')));
            foreach ($queries as $query) {
                $this->assertStringStartsWith('select ', $query['query']);
                $this->assertStringNotContainsString('select *', $query['query']);
                foreach (['help_application_id', 'private_story', 'decision_note', 'payment_attempts', 'applicant_id'] as $private) {
                    $this->assertStringNotContainsString($private, $query['query']);
                }
            }
            $this->assertStringContainsString('limit 21', $queries[0]['query']);
            $this->assertStringNotContainsString('offset', $queries[0]['query']);
            $token = $response->json('next_cursor');
        }
    }

    public function test_fetched_categories_reapply_activity_deletion_and_public_campaign_eligibility(): void
    {
        $records = $this->categories(18);
        $tokens = [];
        foreach (['en', 'ar'] as $locale) {
            $tokens[$locale] = $this->get('/'.$locale)->viewData('categoryCursor');
        }
        $records[8]->forceFill(['is_active' => false])->save();
        $records[9]->delete();
        Campaign::where('category_id', $records[10]->id)->update(['status' => 'draft']);
        Campaign::where('category_id', $records[11]->id)->update(['expires_at' => now()->subSecond()]);
        $records[12]->forceFill(['name_en' => '<script>PUBLIC CATEGORY</script>', 'name_ar' => '<script>AR CATEGORY</script>'])->save();
        foreach (['en', 'ar'] as $locale) {
            DB::enableQueryLog();
            DB::flushQueryLog();
            $response = $this->batchGet(route('home.categories.batch', ['locale' => $locale, 'cursor' => $tokens[$locale]]))->assertOk();
            $queries = DB::getQueryLog();
            DB::disableQueryLog();
            $this->assertCount(1, $queries);
            $this->assertStringContainsString('limit 9', $queries[0]['query']);
            $this->assertStringNotContainsString('offset', $queries[0]['query']);
            $this->assertStringNotContainsString('select *', $queries[0]['query']);
            $this->assertSame(array_column(array_slice($records, 12), 'slug'), $this->keys($response->json('html')));
            $response->assertJsonPath('has_more', false)->assertJsonPath('next_cursor', null);
            $html = $response->json('html');
            $this->assertStringNotContainsString('<script>', $html);
            $this->assertStringContainsString('&lt;script&gt;', $html);
        }
    }

    public function test_fetched_campaigns_reapply_visibility_expiry_status_and_privacy(): void
    {
        $records = $this->campaigns(45);
        $tokens = [];
        foreach (['en', 'ar'] as $locale) {
            $tokens[$locale] = $this->get('/'.$locale)->viewData('campaignCursor');
        }
        foreach ([20 => ['status' => 'draft'], 21 => ['status' => 'paused'], 22 => ['status' => 'cancelled'],
            23 => ['published_at' => now()->addDay()], 24 => ['published_at' => null],
            25 => ['expires_at' => now()->subSecond()]] as $index => $attributes) {
            $records[$index]->forceFill($attributes)->save();
        }
        $records[26]->delete();
        $records[27]->forceFill(['status' => 'funded', 'raised_amount' => '100.00'])->save();
        $records[28]->forceFill(['status' => 'aid_delivery', 'raised_amount' => '100.00'])->save();
        $records[29]->forceFill(['status' => 'completed', 'raised_amount' => '100.00', 'expires_at' => now()->subDay()])->save();
        $records[30]->forceFill(['title_en' => '<script>PUBLIC TITLE</script>', 'title_ar' => '<script>AR TITLE</script>', 'image_alt_en' => '" onerror="PRIVATE SCRIPT'])->save();
        $hiddenCategory = Category::factory()->inactive()->create();
        $records[31]->forceFill(['category_id' => $hiddenCategory->id])->save();
        $deletedCategory = Category::factory()->trashed()->create();
        $records[32]->forceFill(['category_id' => $deletedCategory->id])->save();
        $expected = array_column(array_merge(array_slice($records, 27, 4), array_slice($records, 33)), 'slug');
        foreach (['en', 'ar'] as $locale) {
            $response = $this->batchGet(route('home.campaigns.batch', ['locale' => $locale, 'cursor' => $tokens[$locale]]))->assertOk();
            $this->assertSame($expected, $this->keys($response->json('html')));
            $response->assertJsonPath('has_more', false)->assertJsonPath('next_cursor', null);
            $html = $response->json('html');
            $this->assertStringContainsString('&lt;script&gt;', $html);
            $this->assertStringNotContainsString('<script>', $html);
            $this->assertStringNotContainsString('" onerror="PRIVATE SCRIPT', $html);
            foreach (['PRIVATE APPLICATION SECRET', 'PRIVATE DECISION SECRET', 'help_application_id', 'private_story'] as $private) {
                $this->assertStringNotContainsString($private, $html);
            }
            foreach (array_slice($records, 20, 7) as $hidden) {
                $this->assertNotContains($hidden->slug, $this->keys($html));
            }
        }
    }

    public function test_initial_and_fetched_cards_share_the_same_escaped_blade_rendering(): void
    {
        $this->categories(10);
        $this->campaigns(25);
        foreach (['en', 'ar'] as $locale) {
            $home = $this->get('/'.$locale)->assertOk();
            $initialDom = new DOMDocument;
            @$initialDom->loadHTML('<?xml encoding="UTF-8">'.$home->getContent());
            $initialXpath = new DOMXPath($initialDom);
            foreach (['categories', 'campaigns'] as $kind) {
                $collection = $home->viewData($kind === 'categories' ? 'categories' : 'cases');
                $variable = $kind === 'categories' ? 'categories' : 'cases';
                $html = view('homepage.'.$kind, [$variable => $collection, 'locale' => $locale])->render();
                $this->assertSame($collection->pluck('slug')->all(), $this->keys($html));
                $dom = new DOMDocument;
                @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
                $xpath = new DOMXPath($dom);
                foreach ($xpath->query('//*[@data-carousel-key]') as $card) {
                    $key = $card->getAttribute('data-carousel-key');
                    $initialCard = $initialXpath->query('//*[@data-carousel-key="'.$key.'"]')->item(0);
                    $this->assertNotNull($initialCard);
                    $this->assertSame($dom->saveHTML($card), $initialDom->saveHTML($initialCard));
                }
            }
        }
    }

    public function test_cursor_supports_full_length_multibyte_category_names(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $category = Category::factory()->create(['name_en' => str_repeat('🌿', 255), 'name_ar' => str_repeat('ف', 255), 'display_order' => 0]);
            Campaign::factory()->active()->create(['category_id' => $category->id]);
        }
        foreach (['en', 'ar'] as $locale) {
            $token = $this->get('/'.$locale)->viewData('categoryCursor');
            $this->assertLessThanOrEqual(4096, strlen($token));
            $response = $this->batchGet(route('home.categories.batch', ['locale' => $locale, 'cursor' => $token]))->assertOk();
            $this->assertCount(2, $this->keys($response->json('html')));
            $response->assertJsonPath('has_more', false);
        }
    }

    public function test_throttling_and_server_failure_are_generic_and_protected(): void
    {
        $this->categories(10);
        $token = $this->get('/en')->viewData('categoryCursor');
        $url = route('home.categories.batch', ['locale' => 'en', 'cursor' => $token]);
        for ($i = 0; $i < 30; $i++) {
            $this->batchGet($url)->assertOk();
        }
        $response = $this->batchGet($url)->assertStatus(429)->assertExactJson(['message' => 'Homepage content is unavailable.'])->assertHeader('Retry-After');
        $this->headers($response);
    }

    public function test_unexpected_server_failure_is_safe_even_with_debug_enabled(): void
    {
        $this->mock(PublicHomepageBatchQuery::class, function ($mock): void {
            $mock->shouldReceive('decodeCursor')->andReturn(new Cursor(['display_order' => 0, 'name_en' => 'Boundary', 'id' => 1]));
            $mock->shouldReceive('categories')->andThrow(new \RuntimeException('SECRET SQL /private/path'));
        });
        $response = $this->batchGet('/en/home/categories?cursor=opaque')->assertStatus(500)
            ->assertExactJson(['message' => 'Homepage content is unavailable.']);
        $this->headers($response);
    }
}
