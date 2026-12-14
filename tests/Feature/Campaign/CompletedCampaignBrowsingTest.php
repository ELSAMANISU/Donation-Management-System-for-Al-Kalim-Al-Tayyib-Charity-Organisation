<?php

namespace Tests\Feature\Campaign;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\HelpApplication;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CompletedCampaignBrowsingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->freezeSecond();
        config(['donations.driver' => 'sandbox', 'app.debug' => true]);
    }

    private function completed(array $attributes = []): Campaign
    {
        return Campaign::factory()->completed()->expired()->create($attributes + [
            'title_en' => 'Completed public campaign', 'title_ar' => 'حملة عامة مكتملة',
            'impact_update_en' => 'Public assistance was completed.', 'impact_update_ar' => 'اكتملت المساعدة العامة.',
            'impact_published_at' => now(), 'target_amount' => '100.30', 'raised_amount' => '100.30',
        ]);
    }

    private function donation(Campaign $campaign, string $amount, string $status = 'succeeded', mixed $paidAt = null, string $currency = 'SDG'): void
    {
        DB::table('donations')->insert([
            'reference' => (string) Str::uuid(), 'entry_key' => bin2hex(random_bytes(32)),
            'campaign_id' => $campaign->id, 'amount' => $amount, 'currency' => $currency, 'status' => $status,
            'paid_at' => $paidAt, 'expires_at' => now()->addDay(), 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_completed_mode_uses_public_completion_and_mode_relevant_categories(): void
    {
        $category = Category::factory()->create(['slug' => 'completed-food', 'name_en' => 'Completed food category']);
        $completed = $this->completed(['category_id' => $category->id]);
        $active = Campaign::factory()->active()->create();
        foreach (['funded', 'aidDelivery', 'paused', 'cancelled'] as $state) {
            Campaign::factory()->{$state}()->create();
        }
        Campaign::factory()->create();
        foreach ([['published_at' => null], ['published_at' => now()->addSecond()], ['deleted_at' => now()],
            ['completed_at' => null], ['completed_at' => now()->addSecond()],
            ['category_id' => Category::factory()->inactive()->create()->id],
            ['category_id' => Category::factory()->trashed()->create()->id]] as $hidden) {
            $this->completed($hidden);
        }
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get('/'.$locale.'/cases?status=completed')->assertOk()
                ->assertSee('lang="'.$locale.'" dir="'.($locale === 'ar' ? 'rtl' : 'ltr').'"', false)
                ->assertSee($locale === 'ar' ? 'الحملات المكتملة' : 'Completed campaigns');
            $this->assertSame([$completed->id], $response->viewData('cases')->pluck('id')->all());
            $this->assertContains($category->id, $response->viewData('categories')->pluck('id')->all());
            $this->assertSame([$active->id], $this->get('/'.$locale.'/cases?status=active')->assertOk()->viewData('cases')->pluck('id')->all());
            foreach (['status[]=completed', 'status=unknown', 'status=Completed', 'status=', 'status=%20completed', 'status=completed&category[]=x', 'status=completed&category=absent'] as $invalid) {
                $this->get('/'.$locale.'/cases?'.$invalid)->assertNotFound();
            }
        }
    }

    public function test_completed_pagination_is_nine_newest_first_with_mode_category_and_no_private_query_parameters(): void
    {
        $category = Category::factory()->create(['slug' => 'food']);
        $records = [];
        for ($i = 0; $i < 20; $i++) {
            $records[] = $this->completed(['category_id' => $category->id, 'completed_at' => now()->subHours(intdiv($i, 3)), 'impact_published_at' => null]);
        }
        usort($records, fn ($a, $b) => ($b->completed_at <=> $a->completed_at) ?: ($b->id <=> $a->id));
        $this->completed();
        foreach (['en', 'ar'] as $locale) {
            $seen = [];
            foreach ([1 => 9, 2 => 9, 3 => 2] as $page => $count) {
                $response = $this->get('/'.$locale.'/cases?status=completed&category=food&page='.$page.'&token=PRIVATE_TOKEN')->assertOk();
                $cases = $response->viewData('cases');
                $this->assertCount($count, $cases);
                $this->assertSame(array_column(array_slice($records, ($page - 1) * 9, 9), 'id'), $cases->pluck('id')->all());
                $seen = [...$seen, ...$cases->pluck('id')->all()];
                $this->assertStringContainsString('status=completed', $cases->url(2));
                $this->assertStringContainsString('category=food', $cases->url(2));
                $response->assertDontSee('PRIVATE_TOKEN')->assertSee('class="pagination"', false);
                $response->assertSee(route('cases.index', ['locale' => $locale, 'status' => 'completed', 'category' => 'food']));
            }
            $this->assertSame(array_column($records, 'id'), $seen);
            $this->assertCount(0, $this->get('/'.$locale.'/cases?status=completed&category=food&page=99')->assertOk()->viewData('cases'));
        }
    }

    public function test_completed_cards_have_seal_reference_date_and_only_published_impact_actions(): void
    {
        $published = $this->completed();
        $pending = $this->completed(['impact_published_at' => null, 'impact_update_en' => 'PRIVATE_DRAFT']);
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get('/'.$locale.'/cases?status=completed')->assertOk();
            $dom = new DOMDocument;
            @$dom->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
            $xpath = new DOMXPath($dom);
            foreach ([$published, $pending] as $case) {
                $card = $xpath->query('//*[@data-campaign="'.$case->slug.'"]')->item(0);
                $this->assertNotNull($card);
                $this->assertStringContainsString($case->slug, $card->textContent);
                $this->assertStringContainsString($case->completed_at->format('Y-m-d'), $card->textContent);
                $this->assertStringContainsString($locale === 'ar' ? 'بفضل عطائكم اكتملت الحملة' : 'Completed with your support', $card->textContent);
                $this->assertCount(0, $xpath->query('.//form | .//input | .//a[contains(@href,"/donate")]', $card));
                $this->assertCount(1, $xpath->query('.//*[@aria-valuenow="100"]', $card));
                $this->assertCount($case->id === $published->id ? 1 : 0, $xpath->query('.//a[contains(@href,"/impact")]', $card));
            }
            $response->assertSee($locale === 'ar' ? 'تقرير الأثر قيد الإعداد' : 'Impact report in preparation')->assertDontSee('PRIVATE_DRAFT');
        }
    }

    public function test_completed_details_reconcile_money_successful_activity_and_three_eligible_suggestions(): void
    {
        $case = $this->completed();
        $this->donation($case, '100.10', 'succeeded', now()->subDays(2));
        $this->donation($case, '0.20', 'succeeded', now()->subHour());
        foreach (['pending', 'failed', 'cancelled', 'expired'] as $status) {
            $this->donation($case, '999.00', $status, now());
        }
        $same = Campaign::factory()->active()->create(['category_id' => $case->category_id, 'priority' => 0]);
        $other = Campaign::factory()->active()->count(3)->create(['priority' => 10]);
        Campaign::factory()->funded()->create(['category_id' => $case->category_id]);
        Campaign::factory()->active()->expired()->create(['category_id' => $case->category_id]);
        Campaign::factory()->active()->create(['category_id' => $case->category_id, 'target_amount' => '10.00', 'raised_amount' => '10.00']);
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get(route('cases.show', ['locale' => $locale, 'campaign' => $case->slug]))->assertOk()
                ->assertSee($locale === 'ar' ? 'اكتملت هذه الحملة' : 'This campaign is complete')
                ->assertSee($locale === 'ar' ? 'شكرًا لمساهماتكم' : 'Thank you for your support')
                ->assertSee('100.30 '.($locale === 'ar' ? 'ج.س' : 'SDG'))->assertSee('0.00 '.($locale === 'ar' ? 'ج.س' : 'SDG'))
                ->assertDontSee('name="amount"', false)->assertDontSee('/'.$case->slug.'/donate');
            $summary = $response->viewData('summary');
            $this->assertSame(2, $summary['count']);
            $this->assertSame('100.30', $summary['raised']);
            $this->assertTrue($summary['latest']->equalTo(now()->subHour()));
            $response->assertSee($summary['latest']->locale($locale)->diffForHumans());
            $suggestions = $response->viewData('suggestions');
            $this->assertSame([$same->id, $other[0]->id, $other[1]->id], $suggestions->pluck('id')->all());
            $response->assertSee(route('cases.show', ['locale' => $locale === 'ar' ? 'en' : 'ar', 'campaign' => $case->slug]));
        }
    }

    public function test_report_is_stateless_read_only_private_and_uses_canonical_links_and_localized_public_data(): void
    {
        config(['session.driver' => 'database']);
        $application = HelpApplication::factory()->create(['private_story' => 'PRIVATE_IDENTITY_STORY']);
        $case = $this->completed(['help_application_id' => $application->id, 'image_path' => 'PRIVATE_IMAGE_PATH', 'pause_reason' => 'PRIVATE_INTERNAL_NOTE']);
        $this->donation($case, '100.30', 'succeeded', now()->subDay());
        foreach (['en', 'ar'] as $locale) {
            $canonical = route('cases.impact', ['locale' => $locale, 'campaign' => $case->slug]);
            DB::enableQueryLog();
            DB::flushQueryLog();
            $response = $this->get($canonical.'?capability=PRIVATE_CAPABILITY&token=PRIVATE_TOKEN')->assertOk()
                ->assertHeader('Cache-Control', 'no-store, private')->assertHeader('Pragma', 'no-cache')
                ->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('Referrer-Policy', 'no-referrer')
                ->assertSee('lang="'.$locale.'" dir="'.($locale === 'ar' ? 'rtl' : 'ltr').'"', false)
                ->assertSee($case->{'impact_update_'.$locale})->assertDontSee($case->{'impact_update_'.($locale === 'ar' ? 'en' : 'ar')})
                ->assertSee('rel="canonical" href="'.$canonical.'"', false)->assertSee('data-report-url="'.$canonical.'"', false)->assertDontSee('id="report-url"', false)
                ->assertSee('100.30 '.($locale === 'ar' ? 'ج.س' : 'SDG'))->assertSee('0.00 '.($locale === 'ar' ? 'ج.س' : 'SDG'))
                ->assertSee($case->completed_at->format('Y-m-d'))->assertSee(config('app.public_brand.'.$locale))
                ->assertSee('<noscript>', false)->assertSee('@media print', false)->assertSee('display:none!important', false)
                ->assertDontSee('PRIVATE_')->assertDontSee($application->reference)->assertDontSee('name="amount"', false)
                ->assertDontSee('Delivered amount')->assertDontSee('Delivery count');
            $queries = DB::getQueryLog();
            DB::disableQueryLog();
            $this->assertSame([], $response->headers->getCookies());
            foreach ($queries as $query) {
                $this->assertDoesNotMatchRegularExpression('/\A\s*(insert|update|delete|replace|create|alter|drop)\b/i', $query['query']);
                foreach (['sessions', 'help_applications', 'payment_attempts', 'aid_deliveries', 'audit_logs', 'users', 'select *', 'help_application_id', 'donor_id'] as $private) {
                    $this->assertStringNotContainsString($private, $query['query']);
                }
            }
        }
    }

    public function test_formal_report_has_localized_breadcrumbs_header_tables_and_bottom_actions(): void
    {
        $case = $this->completed(['published_at' => now()->subDays(2), 'completed_at' => now()->subHour(), 'impact_published_at' => now()->subMinute()]);
        $this->donation($case, '100.30', 'succeeded', now()->subDay());
        foreach (['pending', 'failed', 'cancelled', 'expired'] as $status) {
            $this->donation($case, '80.00', $status);
        }
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get(route('cases.impact', ['locale' => $locale, 'campaign' => $case->slug]))->assertOk();
            $dom = new DOMDocument;
            @$dom->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
            $xpath = new DOMXPath($dom);
            $this->assertCount(5, $xpath->query('//nav[contains(@class,"report-breadcrumbs")]//li'));
            $this->assertCount(1, $xpath->query('//nav//li[@aria-current="page"]'));
            foreach ([route('home.localized', ['locale' => $locale]), route('cases.index', ['locale' => $locale]),
                route('cases.index', ['locale' => $locale, 'status' => 'completed']),
                route('cases.show', ['locale' => $locale, 'campaign' => $case->slug])] as $url) {
                $response->assertSee('href="'.$url.'"', false);
            }
            $tables = $xpath->query('//article//table[@class="report-table"]');
            $this->assertCount(3, $tables);
            foreach ($tables as $i => $table) {
                $this->assertCount($i === 2 ? 3 : 4, $xpath->query('.//thead/tr/th[@scope="col"]', $table));
                $this->assertCount($i === 2 ? 3 : 4, $xpath->query('.//tbody/tr/td/bdi', $table));
                $this->assertCount(1, $xpath->query('./caption', $table));
            }
            $this->assertSame('1', trim($xpath->query('.//tbody/tr/td', $tables->item(1))->item(2)->textContent));
            $this->assertSame(config('app.public_brand.'.$locale), trim($xpath->query('//*[contains(@class,"formal-brand")]')->item(0)->textContent));
            $this->assertSame($case->impact_published_at->toIso8601String(), $xpath->query('//header//time')->item(0)->getAttribute('datetime'));
            $this->assertCount(0, $xpath->query('//article//input | //article//textarea | //table//th[@scope="row"]'));
            $this->assertCount(2, $xpath->query('//article/*[last()]//button'));
            $response->assertSeeInOrder([$locale === 'ar' ? 'ملخص الأثر' : 'Impact summary', $case->public_impact ?? $case->{'impact_update_'.$locale}, $locale === 'ar' ? 'معلومات الحملة' : 'Campaign information'])
                ->assertSee($locale === 'ar' ? 'شكرًا لعطائكم' : 'Thank you for your support')
                ->assertDontSee('???', false);
        }
    }

    #[DataProvider('ineligibleReports')]
    public function test_report_fails_closed_with_generic_private_not_found(array $attributes): void
    {
        $attributes = array_map(fn ($value) => $value === 'FUTURE' ? now()->addDay() : $value, $attributes);
        $case = $this->completed($attributes);
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get(route('cases.impact', ['locale' => $locale, 'campaign' => $case->slug]))->assertNotFound()
                ->assertHeader('Cache-Control', 'no-store, private')->assertDontSee($case->slug);
            $this->assertSame('Not Found', $response->getContent());
            $this->assertSame([], $response->headers->getCookies());
        }
    }

    public static function ineligibleReports(): array
    {
        return [
            'active' => [['status' => 'active']], 'funded' => [['status' => 'funded']],
            'aid delivery' => [['status' => 'aid_delivery']], 'cancelled' => [['status' => 'cancelled']],
            'paused' => [['status' => 'paused']], 'draft' => [['status' => 'draft']],
            'unpublished' => [['published_at' => null]], 'future publication' => [['published_at' => 'FUTURE']],
            'archived' => [['deleted_at' => '2026-01-01 00:00:00']],
            'no completion timestamp' => [['completed_at' => null]], 'future completion' => [['completed_at' => 'FUTURE']],
            'draft impact' => [['impact_published_at' => null]], 'future impact' => [['impact_published_at' => 'FUTURE']],
            'missing English' => [['impact_update_en' => '']], 'missing Arabic' => [['impact_update_ar' => '  ']],
            'unsafe content' => [['impact_update_en' => '<script>PRIVATE_SCRIPT</script>', 'impact_update_ar' => '<svg>PRIVATE_SCRIPT</svg>']],
        ];
    }

    public function test_empty_states_corrupt_money_and_unavailable_dates_never_fabricate_public_values(): void
    {
        $category = Category::factory()->create(['slug' => 'empty']);
        foreach (['en', 'ar'] as $locale) {
            $this->get('/'.$locale.'/cases?status=completed&category=empty')->assertOk()->assertSee($locale === 'ar' ? 'لا توجد حملات مكتملة حالياً' : 'No completed campaigns right now');
        }
        $case = $this->completed(['category_id' => $category->id]);
        $this->get('/en/cases/'.$case->slug)->assertOk()->assertSee('No successful donations')->assertSee('Financial figures are currently unavailable.')->assertDontSee('Suggested active campaigns')->assertDontSee('aria-valuenow="100"', false);
        $this->donation($case, '100.00', 'succeeded', null);
        $report = $this->get('/en/cases/'.$case->slug.'/impact')->assertOk()->assertSee('Financial figures are currently unavailable.');
        $this->assertSame(1, $report->viewData('summary')['count']);
        $this->assertNull($report->viewData('summary')['raised']);
        $this->get('/en/cases/'.$case->slug)->assertSee('Unavailable');
        $case->forceFill(['raised_amount' => '99.00'])->save();
        $this->get('/en/cases?status=completed')->assertOk()->assertDontSee('aria-valuenow="100"', false);
        $case->forceFill(['category_id' => Category::factory()->inactive()->create()->id])->save();
        $this->get('/en/cases/'.$case->slug.'/impact')->assertNotFound();
        $this->get('/fr/cases/'.$case->slug.'/impact')->assertNotFound();
    }

    public function test_exact_ledger_summary_across_chunks_and_escaped_public_copy(): void
    {
        $case = $this->completed(['target_amount' => '25.10', 'raised_amount' => '25.10',
            'title_en' => '<script>Public title</script>', 'summary_en' => '<b>Public summary</b>']);
        for ($i = 0; $i < 251; $i++) {
            $this->donation($case, '0.10', 'succeeded', now()->subHour());
        }
        $report = $this->get('/en/cases/'.$case->slug.'/impact')->assertOk()
            ->assertSee($case->title_en)->assertDontSee('<script>Public title</script>', false);
        $this->assertSame(251, $report->viewData('summary')['count']);
        $this->assertSame('25.10', $report->viewData('summary')['raised']);
        $this->assertSame('0.00', $report->viewData('summary')['remaining']);
        $this->get('/en/cases/'.$case->slug)->assertOk()->assertSee($case->summary_en)
            ->assertDontSee('<b>Public summary</b>', false)->assertDontSee('<script>Public title</script>', false)
            ->assertSee($case->title_en)->assertSee('aria-valuenow="100"', false);
    }

    public function test_completed_directory_has_bounded_eager_queries(): void
    {
        $this->completed();
        $queryCount = function (): int {
            DB::enableQueryLog();
            DB::flushQueryLog();
            $response = $this->get('/en/cases?status=completed')->assertOk();
            $queries = DB::getQueryLog();
            DB::disableQueryLog();
            foreach ($response->viewData('cases') as $case) {
                $this->assertTrue($case->relationLoaded('category'));
            }

            return count(array_filter($queries, fn ($query) => str_contains($query['query'], 'campaigns') || str_contains($query['query'], 'categories')));
        };
        $one = $queryCount();
        for ($i = 0; $i < 8; $i++) {
            $this->completed();
        }
        $this->assertSame($one, $queryCount());
    }
}
