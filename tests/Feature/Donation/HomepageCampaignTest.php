<?php

namespace Tests\Feature\Donation;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\HelpApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HomepageCampaignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['donations.driver' => 'sandbox']);
    }

    private function campaign(array $attributes = []): Campaign
    {
        return Campaign::factory()->active()->create($attributes + ['target_amount' => '100.00', 'raised_amount' => '25.00', 'expires_at' => now()->addDay()]);
    }

    public function test_carousel_priority_locale_progress_image_and_safe_queries(): void
    {
        $application = HelpApplication::factory()->create(['private_story' => 'HOMEPAGE SECRET', 'decision_note' => 'HOMEPAGE NOTE']);
        $category = Category::factory()->create(['name_en' => 'English category', 'name_ar' => 'فئة عربية فريدة']);
        $first = $this->campaign(['help_application_id' => $application->id, 'category_id' => $category->id, 'title_en' => 'First English fixture', 'title_ar' => 'عنوان عربي فريد', 'summary_en' => 'English summary fixture', 'summary_ar' => 'ملخص عربي فريد', 'image_alt_en' => 'English alt fixture', 'image_alt_ar' => 'وصف عربي فريد', 'priority' => 100]);
        $second = $this->campaign(['title_en' => 'Second fixture', 'priority' => 99]);
        $third = $this->campaign(['title_en' => 'Third fixture', 'priority' => 98]);
        $fourth = $this->campaign(['title_en' => 'Fourth fixture', 'priority' => 97]);
        $excluded = $this->campaign(['title_en' => 'Fifth carousel fixture', 'priority' => 96]);
        DB::enableQueryLog();
        $response = $this->get('/en')->assertOk()->assertSeeInOrder([$first->title_en, $second->title_en, $third->title_en, $fourth->title_en])->assertSee($excluded->title_en)
            ->assertSee('25.00 SDG')->assertDontSee('100.00 SDG')->assertSee('75.00 SDG')->assertSee('aria-valuenow="25"', false)
            ->assertSee(route('cases.image', ['locale' => 'en', 'campaign' => $first->slug]), false)->assertSee(route('donations.create', ['locale' => 'en', 'campaign' => $first->slug]), false)
            ->assertDontSee($first->summary_en)->assertSee($first->image_alt_en)->assertSee($category->name_en)->assertDontSee($first->title_ar)->assertDontSee($first->summary_ar)->assertDontSee($category->name_ar)
            ->assertDontSee('HOMEPAGE SECRET')->assertDontSee('HOMEPAGE NOTE')->assertDontSee($application->reference);
        $this->assertCount(5, $response->viewData('cases'));
        $queries = DB::getQueryLog();
        DB::disableQueryLog();
        foreach ($queries as $query) {
            foreach (['help_applications', 'help_application_id', 'payment_attempts', 'private_story', 'decision_note', 'applicant_id'] as $private) {
                $this->assertStringNotContainsString($private, $query['query']);
            }
            if (str_contains($query['query'], '"donations"')) {
                $this->assertMatchesRegularExpression('/^select "id", "amount", "currency" from "donations" where "status" = \?/', $query['query']);
                $this->assertSame('succeeded', $query['bindings'][0]);
            }
            if (str_contains($query['query'], 'campaigns')) {
                $this->assertStringNotContainsString('select *', $query['query']);
                $this->assertStringNotContainsString('title_ar', $query['query']);
            }
        }
        $this->get('/ar')->assertOk()->assertSee($first->title_ar)->assertDontSee($first->summary_ar)->assertSee($first->image_alt_ar)->assertSee($category->name_ar)->assertDontSee($first->title_en)->assertDontSee($first->summary_en);
        $this->get('/')->assertOk()->assertSee($first->title_en);
    }

    #[DataProvider('hiddenCampaigns')]
    public function test_homepage_uses_canonical_visibility(array $attributes): void
    {
        foreach ($attributes as $key => $value) {
            if ($value === 'PAST') {
                $attributes[$key] = now()->subSecond();
            } if ($value === 'FUTURE') {
                $attributes[$key] = now()->addDay();
            }
        }
        $this->campaign($attributes + ['title_en' => 'HIDDEN HOMEPAGE FIXTURE']);
        $this->get('/en')->assertOk()->assertDontSee('HIDDEN HOMEPAGE FIXTURE')->assertSee('No published Campaigns at the moment.');
    }

    public static function hiddenCampaigns(): array
    {
        return [[['status' => 'draft']], [['status' => 'paused']], [['status' => 'cancelled']], [['published_at' => null]], [['published_at' => 'FUTURE']], [['expires_at' => 'PAST']], [['deleted_at' => 'PAST']]];
    }

    #[DataProvider('cardLocales')]
    public function test_progress_items_and_funded_status_precede_details_without_donation(string $locale, string $direction, string $progressLabel, string $fundedMessage, string $detailsLabel): void
    {
        $funded = Campaign::factory()->funded()->create(['title_en' => 'Funded presentation fixture', 'title_ar' => 'حملة مكتملة للعرض']);
        $active = $this->campaign(['title_en' => 'Active presentation fixture', 'title_ar' => 'حملة نشطة للعرض']);
        $response = $this->get('/'.$locale)->assertOk()->assertSee('lang="'.$locale.'" dir="'.$direction.'"', false);
        $document = new \DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $xpath = new \DOMXPath($document);
        $cards = $xpath->query('//section[@id="donationCases"]//article');
        $this->assertCount(2, $cards);
        foreach ($cards as $card) {
            $title = trim($xpath->query('.//h3', $card)->item(0)->textContent);
            $isFunded = $title === $funded->{'title_'.$locale};
            $bar = $xpath->query('.//*[@role="progressbar"]', $card)->item(0);
            $this->assertSame($progressLabel, $bar->getAttribute('aria-label'));
            $this->assertSame($isFunded ? '100' : '25', $bar->getAttribute('aria-valuenow'));
            $percentage = $xpath->query('.//span[@class="compact-percentage"]', $card)->item(0);
            $this->assertSame($isFunded ? '100%' : '25%', trim($percentage->textContent));
            $actions = $xpath->query('.//div[@class="compact-donation"]', $card)->item(0);
            $details = $xpath->query('.//a[@class="compact-details"]', $card);
            $this->assertCount(1, $details);
            $this->assertSame($detailsLabel, trim($details->item(0)->textContent));
            $this->assertSame(route($isFunded ? 'cases.show' : 'donations.create', ['locale' => $locale, 'campaign' => $isFunded ? $funded->slug : $active->slug]), $details->item(0)->getAttribute('href'));
            $status = $xpath->query('.//p[@role="status"]', $card);
            if ($isFunded) {
                $this->assertCount(1, $status);
                $this->assertSame($fundedMessage, trim($status->item(0)->textContent));
                $this->assertSame($actions, $status->item(0)->parentNode);
                $this->assertCount(0, $xpath->query('./a', $actions));
                $this->assertCount(0, $xpath->query('.//a[contains(@href, "/donate")]', $card));
            } else {
                $this->assertCount(0, $status);
                $this->assertCount(1, $xpath->query('./a', $actions));
            }
        }
    }

    public static function cardLocales(): array
    {
        return [['en', 'ltr', 'Campaign progress', 'Campaign fully funded.', 'View details'], ['ar', 'rtl', 'تقدم الحملة', 'اكتمل تمويل الحملة.', 'عرض التفاصيل']];
    }

    public function test_compact_cards_keep_full_titles_and_two_money_values_with_existing_destinations(): void
    {
        $category = Category::factory()->create(['name_en' => 'Public category', 'name_ar' => 'فئة عامة']);
        $case = $this->campaign(['category_id' => $category->id,
            'title_en' => str_repeat('Long public title ', 8), 'title_ar' => str_repeat('عنوان حملة طويل ', 8),
            'summary_en' => 'Description belongs on the details page.', 'summary_ar' => 'الوصف الكامل في صفحة التفاصيل.',
            'story_en' => 'Full published campaign story.', 'story_ar' => 'القصة الكاملة للحملة المنشورة.',
            'target_amount' => '100.30', 'raised_amount' => '25.10']);
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get('/'.$locale)->assertOk()->assertDontSee($case->{'summary_'.$locale})
                ->assertDontSee('100.30 '.($locale === 'ar' ? 'ج.س' : 'SDG'));
            $document = new \DOMDocument;
            @$document->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
            $xpath = new \DOMXPath($document);
            $card = $xpath->query('//*[@data-carousel-key="'.$case->slug.'"]')->item(0);
            $this->assertSame($case->{'title_'.$locale}, $xpath->query('.//h3/a', $card)->item(0)->textContent);
            $this->assertSame($category->{'name_'.$locale}, $xpath->query('.//*[@class="compact-category"]', $card)->item(0)->textContent);
            $this->assertCount(2, $xpath->query('.//dl[@class="compact-finances"]/div', $card));
            $this->assertSame($locale === 'ar' ? 'تم جمع' : 'Raised', $xpath->query('.//dt', $card)->item(0)->textContent);
            $this->assertSame($locale === 'ar' ? 'المتبقي' : 'Remaining', $xpath->query('.//dt', $card)->item(1)->textContent);
            $this->assertSame('25.10 '.($locale === 'ar' ? 'ج.س' : 'SDG'), $xpath->query('.//dd', $card)->item(0)->textContent);
            $this->assertSame('75.20 '.($locale === 'ar' ? 'ج.س' : 'SDG'), $xpath->query('.//dd', $card)->item(1)->textContent);
            $donate = $xpath->query('.//*[@class="compact-donation"]/a', $card)->item(0);
            $this->assertSame($locale === 'ar' ? 'تبرع الآن' : 'Donate now', $donate->textContent);
            $this->assertSame(route('donations.create', ['locale' => $locale, 'campaign' => $case->slug]), $donate->getAttribute('href'));
            $this->assertSame($donate->getAttribute('href'), $xpath->query('.//a[@class="compact-details"]', $card)->item(0)->getAttribute('href'));
            $this->assertCount(0, $xpath->query('.//form | .//input | .//button | .//svg | .//i | .//*[@aria-hidden="true"]', $card));
            $this->get(route('cases.show', ['locale' => $locale, 'campaign' => $case->slug]))->assertRedirect($donate->getAttribute('href'));
            $this->get($donate->getAttribute('href'))->assertOk()
                ->assertSee($case->{'summary_'.$locale})->assertSee($case->{'story_'.$locale})->assertSee('100.30 '.($locale === 'ar' ? 'ج.س' : 'SDG'));
            $this->get($donate->getAttribute('href'))->assertOk()->assertSee('100.30 '.($locale === 'ar' ? 'ج.س' : 'SDG'));
        }
        $styles = file_get_contents(resource_path('views/homepage/layout-styles.blade.php'));
        $this->assertStringContainsString('-webkit-line-clamp: 2', $styles);
        $this->assertStringContainsString('height: 144px', $styles);
        $this->assertStringContainsString('margin-top: auto', $styles);
    }

    public function test_compact_card_uses_existing_exact_money_progress_and_unavailable_rules(): void
    {
        $case = $this->campaign();
        // Render model values directly so SQLite decimal affinity cannot round the fixture.
        $case->target_amount = '9999999999999999.99';
        $case->raised_amount = '9999999999999999.98';
        foreach (['en', 'ar'] as $locale) {
            $html = view('homepage.campaign-card', ['case' => $case, 'locale' => $locale])->render();
            $this->assertStringContainsString('9999999999999999.98', $html);
            $this->assertStringContainsString('0.01 '.($locale === 'ar' ? 'ج.س' : 'SDG'), $html);
            $this->assertStringNotContainsString('9999999999999999.99', $html);
        }
        foreach ([['100.00', '150.00', 100], ['0.00', '0.00', 0]] as [$target, $raised, $progress]) {
            $case->target_amount = $target;
            $case->raised_amount = $raised;
            foreach (['en', 'ar'] as $locale) {
                $html = view('homepage.campaign-card', ['case' => $case, 'locale' => $locale])->render();
                $this->assertStringContainsString('aria-valuenow="'.$progress.'"', $html);
                $this->assertStringContainsString($locale === 'ar' ? 'غير متاح' : 'Unavailable', $html);
                $this->assertStringNotContainsString('/donate', $html);
            }
        }
    }

    public function test_campaign_carousel_structure_keeps_every_public_card_in_priority_order(): void
    {
        $this->freezeTime();
        $campaigns = [];
        for ($i = 0; $i < 7; $i++) {
            $campaigns[] = $this->campaign(['priority' => intdiv($i, 2), 'title_en' => 'Campaign '.$i, 'title_ar' => 'Arabic campaign '.$i]);
        }
        usort($campaigns, fn ($a, $b) => ($b->priority <=> $a->priority) ?: ($a->id <=> $b->id));
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get('/'.$locale)->assertOk();
            $this->assertSame(array_column($campaigns, 'slug'), $response->viewData('cases')->pluck('slug')->all());
            $dom = new \DOMDocument;
            @$dom->loadHTML('<?xml encoding="UTF-8">'.$response->getContent());
            $xpath = new \DOMXPath($dom);
            $root = $xpath->query('//*[@id="donationCases"]//*[@data-home-carousel]')->item(0);
            $this->assertSame('4', $root->getAttribute('data-page-size'));
            $this->assertSame('1', $root->getAttribute('data-step'));
            $cards = $xpath->query('.//*[@data-carousel-item]', $root);
            $this->assertCount(7, $cards);
            foreach ($cards as $index => $card) {
                $this->assertFalse($card->hasAttribute('hidden'));
                $this->assertSame($campaigns[$index]->{'title_'.$locale}, trim($xpath->query('.//h3', $card)->item(0)->textContent));
                $this->assertSame(route('cases.image', ['locale' => $locale, 'campaign' => $campaigns[$index]->slug]), $xpath->query('.//img', $card)->item(0)->getAttribute('src'));
            }
            $this->assertCount(4, array_slice($response->viewData('cases')->all(), 0, (int) $root->getAttribute('data-page-size')));
            $this->assertCount(2, $xpath->query('.//button[@type="button"][@aria-controls="homepage-campaign-track"]', $root));
            $this->assertCount(1, $xpath->query('.//progress[@data-carousel-progress]', $root));
            $this->assertCount(1, $xpath->query('.//*[@data-carousel-position][@aria-live="polite"]', $root));
            $response->assertSee($locale === 'ar' ? 'عرض جميع الحملات' : 'View all campaigns');
        }
    }

    public function test_loading_more_cards_does_not_add_per_card_queries(): void
    {
        $this->campaign();
        $queryCount = function (): int {
            DB::enableQueryLog();
            DB::flushQueryLog();
            $this->get('/en')->assertOk();
            $queries = DB::getQueryLog();
            DB::disableQueryLog();
            foreach ($queries as $query) {
                $this->assertStringNotContainsString('select *', $query['query']);
            }

            return count($queries);
        };
        $small = $queryCount();
        for ($i = 0; $i < 20; $i++) {
            $this->campaign();
        }
        $this->assertSame($small, $queryCount());
    }

    public function test_category_visibility_empty_funded_and_legacy_controls(): void
    {
        $campaign = $this->campaign(['title_en' => 'Inactive homepage fixture']);
        $campaign->category->forceFill(['is_active' => false])->save();
        $this->get('/en')->assertOk()->assertDontSee($campaign->title_en)->assertSee('No published Campaigns at the moment.');
        $this->get('/ar')->assertOk()->assertSee('لا توجد حملات منشورة حالياً.');
        $funded = Campaign::factory()->funded()->create(['title_en' => 'Funded homepage fixture']);
        $page = $this->get('/en')->assertOk()->assertSee($funded->title_en)->assertSee('Campaign fully funded.')->assertDontSee('/'.$funded->slug.'/donate');
        $source = file_get_contents(resource_path('views/welcome.blade.php'));
        foreach (['SAR', '18,450', '34,200', '51,000', '12,300', '26,000', '40,000', '100,000', '30,000', 'case-input-group', 'parseFloat', 'handleDonate', 'Case 1: Quran Education', 'Min. 10', 'data-progress='] as $legacy) {
            $this->assertStringNotContainsString($legacy, $source);
        }
        $section = explode('<section id="donationCases">', $page->getContent())[1];
        $section = explode('</section>', $section)[0];
        $this->assertStringNotContainsString('unsplash', $section);
        $this->assertStringNotContainsString('<input', $section);
        $this->assertSame(2, substr_count($section, '<button type="button"'));
    }
}
