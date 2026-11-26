<?php

namespace Tests\Feature\Campaign;

use App\Models\Campaign;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CampaignNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->freezeTime();
        config(['donations.driver' => 'sandbox']);
    }

    private function assertCardDestinations(string $html, string $locale, string $attribute, string $detailsClass, string $donateClass): void
    {
        $dom = new DOMDocument;
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        $xpath = new DOMXPath($dom);
        $cards = $xpath->query('//article[@'.$attribute.']');
        $this->assertGreaterThan(0, $cards->length);
        foreach ($cards as $card) {
            $destination = route('donations.create', ['locale' => $locale, 'campaign' => $card->getAttribute($attribute)]);
            foreach ([$detailsClass, $donateClass] as $class) {
                $links = $xpath->query('.//a[@class="'.$class.'"]', $card);
                $this->assertCount(1, $links);
                $this->assertSame($destination, $links->item(0)->getAttribute('href'));
            }
        }
    }

    public function test_initial_batch_and_directory_actions_use_the_same_localized_donation_destination(): void
    {
        Campaign::factory()->active()->count(21)->create(['target_amount' => '100.00', 'raised_amount' => '25.00']);
        foreach (['en', 'ar'] as $locale) {
            $home = $this->get('/'.$locale)->assertOk();
            $this->assertCardDestinations($home->getContent(), $locale, 'data-carousel-key', 'compact-details', 'btn-details');
            $batch = $this->get(route('home.campaigns.batch', ['locale' => $locale, 'cursor' => $home->viewData('campaignCursor')]), ['Accept' => 'application/json'])->assertOk();
            $this->assertCardDestinations($batch->json('html'), $locale, 'data-carousel-key', 'compact-details', 'btn-details');
            $directory = $this->get(route('cases.index', ['locale' => $locale]))->assertOk();
            $this->assertCardDestinations($directory->getContent(), $locale, 'data-campaign', 'details-link', 'donate-button');
        }
    }

    public function test_legacy_details_redirect_once_to_the_existing_localized_form(): void
    {
        $campaign = Campaign::factory()->active()->create(['slug' => 'navigation-fixture', 'target_amount' => '100.00', 'raised_amount' => '25.00']);
        foreach (['en', 'ar'] as $locale) {
            $destination = route('donations.create', ['locale' => $locale, 'campaign' => $campaign->slug]);
            $this->get(route('cases.show', ['locale' => $locale, 'campaign' => $campaign->slug]).'?next=https://example.com')
                ->assertStatus(302)->assertRedirect($destination);
            $this->get($destination)->assertOk()->assertViewIs('donations.create')
                ->assertSee('name="amount"', false)->assertSee('name="_token"', false)
                ->assertSee(route('donations.store', ['locale' => $locale, 'campaign' => $campaign->slug]), false);
        }
    }

    #[DataProvider('ineligibleCampaigns')]
    public function test_ineligible_campaigns_never_redirect_to_or_expose_a_donation_form(array $attributes, bool $visible): void
    {
        $attributes = array_map(fn ($value) => $value === 'PAST' ? now()->subDay() : ($value === 'FUTURE' ? now()->addDay() : $value), $attributes);
        $campaign = Campaign::factory()->active()->create($attributes + ['target_amount' => '100.00', 'raised_amount' => '25.00']);
        foreach (['en', 'ar'] as $locale) {
            $details = $this->get(route('cases.show', ['locale' => $locale, 'campaign' => $campaign->slug]));
            $details->assertStatus($visible ? 200 : 404)->assertDontSee('name="amount"', false);
            $this->get(route('donations.create', ['locale' => $locale, 'campaign' => $campaign->slug]))->assertNotFound();
        }
    }

    public static function ineligibleCampaigns(): array
    {
        return [
            'draft' => [['status' => 'draft'], false],
            'paused' => [['status' => 'paused'], false],
            'cancelled' => [['status' => 'cancelled'], false],
            'unpublished' => [['published_at' => null], false],
            'future publication' => [['published_at' => 'FUTURE'], false],
            'expired' => [['expires_at' => 'PAST'], false],
            'deleted' => [['deleted_at' => 'PAST'], false],
            'completed' => [['status' => 'completed'], true],
            'funded' => [['status' => 'funded'], true],
            'delivery' => [['status' => 'aid_delivery'], true],
            'target reached' => [['raised_amount' => '100.00'], true],
            'invalid target' => [['target_amount' => '0.00'], true],
        ];
    }

    public function test_disabled_checkout_and_inactive_category_preserve_existing_visibility(): void
    {
        $campaign = Campaign::factory()->active()->create();
        config(['donations.driver' => 'disabled']);
        $this->get('/en/cases/'.$campaign->slug)->assertOk()->assertDontSee('name="amount"', false);
        $this->get('/en/cases/'.$campaign->slug.'/donate')->assertNotFound();
        config(['donations.driver' => 'sandbox']);
        $campaign->category->forceFill(['is_active' => false])->save();
        $this->get('/en/cases/'.$campaign->slug)->assertNotFound();
        $this->get('/en/cases/'.$campaign->slug.'/donate')->assertNotFound();
    }
}
