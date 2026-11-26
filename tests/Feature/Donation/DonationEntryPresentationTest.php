<?php

namespace Tests\Feature\Donation;

use App\Enums\CampaignStatus;
use App\Models\Campaign;
use App\Models\User;
use Brick\Math\BigDecimal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DonationEntryPresentationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['donations.driver' => 'sandbox']);
        $this->freezeSecond();
    }

    private function campaign(): Campaign
    {
        return Campaign::factory()->active()->create([
            'target_amount' => '300.00', 'raised_amount' => '100.01',
            'title_en' => 'Public medical campaign', 'title_ar' => 'حملة طبية عامة',
            'summary_en' => 'Public summary', 'summary_ar' => 'ملخص عام',
            'story_en' => 'Public story', 'story_ar' => 'قصة عامة',
            'image_alt_en' => 'Campaign photograph', 'image_alt_ar' => 'صورة الحملة',
        ]);
    }

    private function donation(Campaign $campaign, string $status, mixed $paidAt): void
    {
        DB::table('donations')->insert([
            'reference' => (string) Str::uuid(), 'entry_key' => bin2hex(random_bytes(32)),
            'campaign_id' => $campaign->id, 'donor_id' => User::factory()->create(['name' => 'PRIVATE DONOR', 'email' => Str::uuid().'@private.example'])->id,
            'amount' => '10.00', 'currency' => 'SDG', 'status' => $status,
            'anonymous' => true, 'capability_hash' => 'PRIVATE CAPABILITY',
            'expires_at' => now()->addDay(), 'paid_at' => $paidAt,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public static function locales(): array
    {
        return [['en', 'ltr'], ['ar', 'rtl']];
    }

    #[DataProvider('locales')]
    public function test_public_presentation_and_successful_activity_are_localized_and_private(string $locale, string $direction): void
    {
        $campaign = $this->campaign();
        $this->donation($campaign, 'succeeded', now()->subMinutes(10));
        $latest = now()->subMinutes(5);
        $this->donation($campaign, 'succeeded', $latest);
        foreach (['pending', 'failed', 'cancelled', 'expired'] as $status) {
            $this->donation($campaign, $status, now()->subMinute());
        }
        $this->donation($this->campaign(), 'succeeded', now());
        $campaign->load('category');
        DB::flushQueryLog();
        DB::enableQueryLog();
        $response = $this->get('/'.$locale.'/cases/'.$campaign->slug.'/donate')->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')->assertHeader('Pragma', 'no-cache')
            ->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('Referrer-Policy', 'no-referrer')
            ->assertSee('lang="'.$locale.'" dir="'.$direction.'"', false)
            ->assertSee(route('cases.image', ['locale' => $locale, 'campaign' => $campaign->slug]), false)
            ->assertSee($campaign->{'title_'.$locale})->assertSee($campaign->{'summary_'.$locale})
            ->assertSee($campaign->{'story_'.$locale})->assertSee($campaign->category->{'name_'.$locale})
            ->assertSee('33.34%')->assertSee('aria-valuenow="33.34"', false)
            ->assertSee('100.01 '.($locale === 'ar' ? 'ج.س' : 'SDG'))
            ->assertSee('300.00 '.($locale === 'ar' ? 'ج.س' : 'SDG'))
            ->assertSee('199.99 '.($locale === 'ar' ? 'ج.س' : 'SDG'))
            ->assertSee($latest->copy()->locale($locale)->diffForHumans())
            ->assertSee('datetime="'.$latest->toIso8601String().'"', false)
            ->assertSee($locale === 'ar' ? 'متابعة إلى الدفع' : 'Continue to payment')
            ->assertSee('aria-current="step"', false)->assertSee('name="_token"', false)
            ->assertDontSee('name="anonymous"', false)->assertDontSee('PRIVATE DONOR')->assertDontSee('PRIVATE CAPABILITY')
            ->assertDontSee('@private.example')->assertDontSee('Academic sandbox')->assertDontSee('sandbox checkout')
            ->assertDontSee('عرض جامعي')->assertDontSee('معاملة مالية حقيقية')->assertDontSee('amount-help');
        $this->assertSame(2, $response->viewData('successfulDonationCount'));
        $this->assertTrue($response->viewData('latestDonationAt')->equalTo($latest));
        $queries = collect(DB::getQueryLog())->pluck('query');
        DB::disableQueryLog();
        $aggregate = $queries->filter(fn ($sql) => str_contains($sql, 'COUNT(*) AS successful_count'));
        $this->assertCount(1, $aggregate);
        $this->assertCount(3, $queries);
        $this->assertStringContainsString('MAX(paid_at)', $aggregate->first());
        $this->assertFalse($queries->contains(fn ($sql) => preg_match('/\b(?:insert|update|delete)\b/i', $sql) === 1));
        $this->assertFalse($queries->contains(fn ($sql) => str_contains($sql, 'payment_attempts') || str_contains($sql, 'help_applications') || str_contains($sql, 'assistance_coordinations')));
        $case = $response->viewData('case');
        foreach (['help_application_id', 'image_path', 'created_by', 'impact_update_'.$locale] as $field) {
            $this->assertArrayNotHasKey($field, $case->getAttributes());
        }
        foreach (['10', '15', '20'] as $preset) {
            $response->assertSee('type="button" data-donation-amount="'.$preset.'" aria-pressed="false"', false);
        }
        $response->assertSeeInOrder(['campaign-details', 'donation-form-card'], false);
    }

    #[DataProvider('locales')]
    public function test_no_donations_state_and_escaping(string $locale, string $direction): void
    {
        $campaign = $this->campaign();
        $campaign->update(['story_'.$locale => '<script>private-looking-content</script>']);
        $this->donation($campaign, 'pending', now());
        $response = $this->get('/'.$locale.'/cases/'.$campaign->slug.'/donate')->assertOk()
            ->assertSee($locale === 'ar' ? 'لا توجد تبرعات بعد' : 'No donations yet')
            ->assertSee('&lt;script&gt;private-looking-content&lt;/script&gt;', false)
            ->assertDontSee('<script>private-looking-content</script>', false);
        $this->assertSame(0, $response->viewData('successfulDonationCount'));
        $this->assertNull($response->viewData('latestDonationAt'));
    }

    public static function submittedAmounts(): array
    {
        return [['10', '0'], ['15', '1'], ['20', '0'], ['12.34', '1']];
    }

    #[DataProvider('submittedAmounts')]
    public function test_presets_custom_amount_and_checkbox_values_use_existing_workflow(string $amount, string $anonymous): void
    {
        $this->actingAs(User::factory()->create());
        $campaign = $this->campaign();
        $response = $this->get('/en/cases/'.$campaign->slug.'/donate')->assertOk()
            ->assertSee('type="hidden" name="anonymous" value="0"', false)
            ->assertSee('id="anonymous" name="anonymous" type="checkbox" value="1"', false);
        // PHP form parsing retains the last same-name field: checkbox 1 when checked, hidden 0 otherwise.
        parse_str('anonymous=0'.($anonymous === '1' ? '&anonymous=1' : ''), $parsed);
        $this->post('/en/cases/'.$campaign->slug.'/donate', [
            'amount' => $amount, 'anonymous' => $parsed['anonymous'], 'idempotency_token' => $response->viewData('idempotencyToken'),
        ])->assertRedirect();
        $this->assertDatabaseHas('donations', ['campaign_id' => $campaign->id, 'amount' => (string) BigDecimal::of($amount)->toScale(2), 'anonymous' => $anonymous === '1']);
    }

    public function test_validation_errors_remain_next_to_amount_without_flashing_input(): void
    {
        $campaign = $this->campaign();
        $token = $this->get('/en/cases/'.$campaign->slug.'/donate')->viewData('idempotencyToken');
        $this->post('/en/cases/'.$campaign->slug.'/donate', ['amount' => '200', 'idempotency_token' => $token])
            ->assertSessionHasErrors('amount')->assertSessionMissing('_old_input');
        $this->get('/en/cases/'.$campaign->slug.'/donate')->assertOk()
            ->assertSee('aria-invalid="true"', false)->assertSee('aria-describedby="donation-errors"', false)
            ->assertSee('Amount exceeds the remaining target.');
        $this->assertDatabaseCount('donations', 0);
    }

    public function test_completed_expired_hidden_deleted_and_inactive_categories_cannot_donate(): void
    {
        foreach (['completed', 'expired', 'unpublished', 'deleted', 'inactive-category', 'deleted-category'] as $condition) {
            $campaign = $this->campaign();
            match ($condition) {
                'completed' => $campaign->forceFill(['status' => CampaignStatus::Completed])->save(),
                'expired' => $campaign->forceFill(['expires_at' => now()->subSecond()])->save(),
                'unpublished' => $campaign->forceFill(['published_at' => null])->save(),
                'deleted' => $campaign->delete(),
                'inactive-category' => $campaign->category->forceFill(['is_active' => false])->save(),
                'deleted-category' => $campaign->category->delete(),
            };
            foreach (['en', 'ar'] as $locale) {
                $this->get('/'.$locale.'/cases/'.$campaign->slug.'/donate')->assertNotFound();
            }
        }
        $this->get('/fr/cases/unknown/donate')->assertNotFound();
    }
}
