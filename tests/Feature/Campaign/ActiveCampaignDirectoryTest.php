<?php

namespace Tests\Feature\Campaign;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\HelpApplication;
use App\Services\DonationMoney;
use App\Services\PublicCampaignQuery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ActiveCampaignDirectoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->freezeSecond();
        config(['donations.driver' => 'sandbox']);
    }

    public function test_directory_and_donation_entry_share_eligibility_without_hiding_completed_details(): void
    {
        $eligible = Campaign::factory()->active()->create(['target_amount' => '100.00', 'raised_amount' => '20.00']);
        $completed = Campaign::factory()->completed()->expired()->create(['impact_published_at' => now()]);
        $excluded = [$completed];
        foreach (['draft', 'paused', 'funded', 'aidDelivery', 'cancelled'] as $state) {
            $excluded[] = $state === 'draft' ? Campaign::factory()->create() : Campaign::factory()->{$state}()->create();
        }
        foreach ([['published_at' => null], ['published_at' => now()->addSecond()], ['expires_at' => now()],
            ['deleted_at' => now()], ['raised_amount' => '100.00'], ['raised_amount' => '110.00'],
            ['target_amount' => '0.00'], ['raised_amount' => '-1.00']] as $attributes) {
            $excluded[] = Campaign::factory()->active()->create($attributes + ['target_amount' => '100.00']);
        }
        foreach ([Category::factory()->inactive()->create(), Category::factory()->trashed()->create()] as $category) {
            $excluded[] = Campaign::factory()->active()->create(['category_id' => $category->id]);
        }
        foreach (['en', 'ar'] as $locale) {
            $home = $this->get('/'.$locale)->assertOk();
            $this->assertSame([$eligible->id], $home->viewData('cases')->pluck('id')->all());
            $response = $this->get('/'.$locale.'/cases')->assertOk();
            $this->assertSame([$eligible->id], $response->viewData('cases')->pluck('id')->all());
            $this->get(route('donations.create', ['locale' => $locale, 'campaign' => $eligible->slug]))->assertOk();
            foreach ($excluded as $campaign) {
                $response->assertDontSee('data-campaign="'.$campaign->slug.'"', false);
                $this->get(route('donations.create', ['locale' => $locale, 'campaign' => $campaign->slug]))->assertNotFound();
            }
            $this->get(route('cases.show', ['locale' => $locale, 'campaign' => $completed->slug]))->assertOk()->assertSee($completed->{'impact_update_'.$locale});
        }
        foreach (app(PublicCampaignQuery::class)->donationContent('en')->get() as $campaign) {
            $this->assertTrue(DonationMoney::eligible($campaign));
        }
        config(['donations.driver' => 'disabled']);
        $this->assertCount(0, $this->get('/en/cases')->assertOk()->viewData('cases'));
    }

    public function test_nine_per_page_stable_order_and_validated_category_links_in_both_languages(): void
    {
        $category = Category::factory()->create(['slug' => 'food']);
        $records = [];
        for ($i = 0; $i < 20; $i++) {
            $records[] = Campaign::factory()->active()->create(['category_id' => $category->id,
                'priority' => intdiv(19 - $i, 5), 'published_at' => now()->subMinutes($i % 3)]);
        }
        usort($records, fn ($a, $b) => ($b->priority <=> $a->priority) ?: ($b->published_at <=> $a->published_at) ?: ($a->id <=> $b->id));
        Campaign::factory()->active()->create();
        foreach (['en', 'ar'] as $locale) {
            $seen = [];
            foreach ([1 => 9, 2 => 9, 3 => 2] as $page => $count) {
                $response = $this->get('/'.$locale.'/cases?category=food&page='.$page.'&private_story=SECRET')->assertOk()->assertDontSee('SECRET');
                $cases = $response->viewData('cases');
                $this->assertCount($count, $cases);
                $this->assertSame(array_column(array_slice($records, ($page - 1) * 9, 9), 'id'), $cases->pluck('id')->all());
                $response->assertSee('class="campaign-back"', false)
                    ->assertSee(route('home.localized', $locale).'#services', false)
                    ->assertSee(route('home.localized', $locale).'#impactAreas', false);
                $pagination = str($response->getContent())->after('<nav class="pagination"')->before('</nav>');
                $this->assertSame(2, $pagination->substrCount('<svg'));
                $this->assertSame('', trim(strip_tags('<nav'.$pagination.'</nav>')));
                $this->assertSame($page === 2 ? 0 : 1, $pagination->substrCount('disabled'));
                $seen = [...$seen, ...$cases->pluck('id')->all()];
                $this->assertStringContainsString('category=food', $cases->url(2));
                $this->assertStringNotContainsString('private_story', $cases->url(2));
                $response->assertSee('aria-current="page"', false)->assertSee('class="pagination"', false);
                $response->assertSee('href="'.route('cases.index', ['locale' => $locale, 'category' => 'food']).'"', false);
            }
            $this->assertSame(array_column($records, 'id'), $seen);
            $this->assertCount(0, $this->get('/'.$locale.'/cases?category=food&page=99')->assertOk()->viewData('cases'));
            foreach (['category[]=food', 'category=FOOD', 'category=absent', 'category=%3Csvg%3E'] as $invalid) {
                $this->get('/'.$locale.'/cases?'.$invalid)->assertNotFound();
            }
        }
    }

    public function test_localized_cards_exact_money_public_projection_and_bounded_eager_loading(): void
    {
        $application = HelpApplication::factory()->create(['private_story' => 'PRIVATE_APPLICANT']);
        $category = Category::factory()->create(['name_en' => 'Food support', 'name_ar' => 'مساعدة غذائية']);
        $case = Campaign::factory()->active()->create(['category_id' => $category->id, 'help_application_id' => $application->id,
            'title_en' => '<script>English title</script>', 'title_ar' => '<script>عنوان عربي</script>',
            'summary_en' => 'English summary', 'summary_ar' => 'ملخص عربي',
            'target_amount' => '123.45', 'raised_amount' => '23.45', 'story_en' => 'PRIVATE_DIRECTORY_STORY',
            'image_path' => 'PRIVATE_IMAGE_PATH', 'pause_reason' => 'PRIVATE_INTERNAL_NOTE']);
        $emptyCategory = Category::factory()->create(['name_en' => 'Unused category']);
        $completedCategory = Category::factory()->create(['name_en' => 'Completed only']);
        Campaign::factory()->completed()->create(['category_id' => $completedCategory->id]);
        foreach (['en', 'ar'] as $locale) {
            DB::enableQueryLog();
            DB::flushQueryLog();
            $response = $this->get('/'.$locale.'/cases')->assertOk();
            $queries = DB::getQueryLog();
            DB::disableQueryLog();
            $response->assertSee('lang="'.$locale.'" dir="'.($locale === 'ar' ? 'rtl' : 'ltr').'"', false)
                ->assertSee($locale === 'ar' ? 'الحملات النشطة' : 'Active Campaigns')
                ->assertSee($case->{'title_'.$locale})->assertSee($case->{'summary_'.$locale})->assertSee($category->{'name_'.$locale})
                ->assertDontSee('<script>', false)->assertDontSee($case->{'summary_'.($locale === 'ar' ? 'en' : 'ar')})
                ->assertSee('23.45')->assertSee('100.00')->assertSee('aria-valuenow="19"', false)
                ->assertSee(route('donations.create', ['locale' => $locale, 'campaign' => $case->slug]))
                ->assertSee('class="details-link" href="'.route('donations.create', ['locale' => $locale, 'campaign' => $case->slug]).'"', false)
                ->assertSee(route('cases.image', ['locale' => $locale, 'campaign' => $case->slug]))
                ->assertSee('this.onerror=null; this.hidden=true;', false)
                ->assertDontSee('Sandbox')->assertDontSee('تجريبية')->assertSee($emptyCategory->{'name_'.$locale})->assertSee($completedCategory->{'name_'.$locale})
                ->assertDontSee('PRIVATE_')->assertDontSee($application->reference)->assertDontSee('name="amount"', false);
            $campaignQueries = array_filter($queries, fn ($query) => str_contains($query['query'], 'campaigns'));
            foreach ($campaignQueries as $query) {
                foreach (['help_application_id', 'story_en', 'story_ar', 'image_path', 'donations', 'coordination', 'select *'] as $private) {
                    $this->assertStringNotContainsString($private, $query['query']);
                }
            }
            $this->assertTrue($response->viewData('cases')->first()->relationLoaded('category'));
        }
        $countQueries = function (): int {
            DB::enableQueryLog();
            DB::flushQueryLog();
            $this->get('/en/cases')->assertOk();
            $count = count(array_filter(DB::getQueryLog(), fn ($query) => str_contains($query['query'], 'campaigns') || str_contains($query['query'], 'categories')));
            DB::disableQueryLog();

            return $count;
        };
        $one = $countQueries();
        Campaign::factory()->active()->count(8)->create();
        $this->assertSame($one, $countQueries());
    }

    public function test_empty_states_and_active_categories_without_eligible_campaigns(): void
    {
        $category = Category::factory()->create(['slug' => 'empty-category']);
        foreach (['en', 'ar'] as $locale) {
            $this->get('/'.$locale.'/cases')->assertOk()->assertSee($locale === 'ar' ? 'لا توجد حملات نشطة حالياً' : 'No active campaigns right now');
            $this->get('/'.$locale.'/cases?category='.$category->slug)->assertOk()
                ->assertSee($locale === 'ar' ? 'لا توجد حملات متاحة حالياً في هذه الفئة.' : 'No campaigns are currently available in this category.');
        }
    }
}
