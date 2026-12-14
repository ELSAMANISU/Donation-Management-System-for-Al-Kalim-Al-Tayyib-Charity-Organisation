<?php

namespace Tests\Feature\HelpApplication;

use App\Enums\HelpApplicationStatus;
use App\Models\Campaign;
use App\Models\HelpApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class PersonalAccountTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_lists_available_services_and_keeps_campaign_details_on_the_tracking_page(): void
    {
        config(['donations.driver' => 'sandbox']);
        $owner = User::factory()->user()->create(['name' => 'Sam Account']);
        $application = HelpApplication::factory()->campaignActive()->for($owner, 'applicant')->create();
        $campaign = Campaign::factory()->active()->create([
            'help_application_id' => $application->id,
            'target_amount' => '100.00',
            'raised_amount' => '25.25',
        ]);

        $this->actingAs($owner)->get(route('dashboard'))->assertOk()
            ->assertSeeText('Sam Account')->assertSeeText('Campaign active')
            ->assertSee(route('help-applications.index'))->assertSee(route('donations.index', 'en'))
            ->assertSee(route('profile.edit'))->assertSee(route('cases.index', 'en'))
            ->assertDontSee($campaign->title_en)->assertDontSee($application->reference)
            ->assertDontSee('campaign-funding');

        $this->get(route('help-applications.index'))->assertOk()
            ->assertSee($application->reference)->assertSee($campaign->title_en)
            ->assertSee(route('cases.show', ['en', $campaign->slug]))
            ->assertSee(route('cases.image', ['en', $campaign->slug]))
            ->assertSeeText('100.00 SDG')->assertSeeText('25.25 SDG')->assertSeeText('74.75 SDG')
            ->assertSee('value="25" max="100"', false)
            ->assertDontSee($application->private_story);
    }

    public function test_tracking_hides_unpublished_and_other_applicants_records_and_prefers_the_open_application(): void
    {
        $owner = User::factory()->user()->create();
        $completed = HelpApplication::factory()->completed()->for($owner, 'applicant')->create();
        $other = HelpApplication::factory()->campaignActive()->create();
        $otherCampaign = Campaign::factory()->active()->create(['help_application_id' => $other->id]);

        $this->actingAs($owner)->get(route('help-applications.index'))->assertOk()
            ->assertSee($completed->reference)->assertSee(route('help-applications.create'))
            ->assertDontSee($other->reference)->assertDontSee($otherCampaign->title_en);
        $this->get(route('help-applications.edit', $other))->assertForbidden();

        $open = HelpApplication::factory()->convertedToCampaign()->for($owner, 'applicant')->create();
        $unpublished = Campaign::factory()->create(['help_application_id' => $open->id]);

        $this->get(route('help-applications.index'))->assertOk()
            ->assertSee($open->reference)->assertDontSee($completed->reference)
            ->assertDontSee($unpublished->title_en)->assertDontSee('campaign-funding');
    }

    public function test_completed_campaign_uses_reconciled_funding_and_ignores_pending_donations(): void
    {
        $application = HelpApplication::factory()->completed()->create();
        $campaign = Campaign::factory()->completed()->expired()->create([
            'help_application_id' => $application->id,
            'target_amount' => '100.00',
            'raised_amount' => '100.00',
        ]);

        foreach (['pending' => '50.00', 'succeeded' => '100.00'] as $status => $amount) {
            DB::table('donations')->insert([
                'reference' => (string) Str::uuid(),
                'entry_key' => hash('sha256', $status),
                'campaign_id' => $campaign->id,
                'amount' => $amount,
                'status' => $status,
                'expires_at' => now()->addDay(),
                'paid_at' => $status === 'succeeded' ? now()->subHour() : null,
            ]);
        }

        $url = route('help-applications.index');
        $this->actingAs($application->applicant)->get($url)->assertOk()
            ->assertSee($campaign->title_en)->assertSeeText('100.00 SDG')
            ->assertSeeText('0.00 SDG')->assertSee('value="100" max="100"', false);

        $campaign->forceFill(['raised_amount' => '99.00'])->save();
        $this->get($url)->assertOk()->assertSee($campaign->title_en)
            ->assertSeeText('Fundraising figures are currently unavailable.')
            ->assertDontSeeText('99.00 SDG')->assertDontSee('campaign-funding');
    }

    public function test_each_application_status_is_current_without_inventing_a_successful_branch(): void
    {
        foreach (HelpApplicationStatus::cases() as $status) {
            $application = HelpApplication::factory()->create([
                'status' => $status,
                'open_slot' => $status->isOpen() ? true : null,
            ]);
            $page = $this->actingAs($application->applicant)->get(route('help-applications.index'));
            $page->assertOk()->assertSee('data-step="'.$status->value.'" data-progress="current"', false);

            if (in_array($status, [HelpApplicationStatus::Rejected, HelpApplicationStatus::Appealed, HelpApplicationStatus::Closed, HelpApplicationStatus::AdditionalInformationRequired], true)) {
                $page->assertDontSee('data-step="approved"', false)
                    ->assertDontSee('data-progress="upcoming"', false);
            }
        }
    }

    public function test_arabic_uses_rtl_localized_status_and_service_links(): void
    {
        app()->setLocale('ar');
        config(['donations.driver' => 'sandbox']);
        $application = HelpApplication::factory()->rejected()->create();

        $this->actingAs($application->applicant)->get(route('dashboard'))->assertOk()
            ->assertSee('lang="ar" dir="rtl"', false)->assertSeeText('مرفوض')
            ->assertSee(route('donations.index', 'ar'))->assertSee(route('cases.index', 'ar'));
        $this->get(route('help-applications.index'))->assertOk()
            ->assertSee('lang="ar" dir="rtl"', false)->assertSeeText('طلب المساعدة الخاص بي')
            ->assertSeeText('مرفوض')->assertDontSee('Current stage');
    }
}
