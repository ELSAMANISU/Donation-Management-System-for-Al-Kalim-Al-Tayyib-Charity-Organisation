<?php

namespace Tests\Feature\Donation;

use App\Data\PublicHomepageStatistics;
use App\Models\Campaign;
use App\Models\Category;
use App\Services\PublicHomepageStatisticsQuery;
use Illuminate\Database\Connection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicHomepageStatisticsTest extends TestCase
{
    use RefreshDatabase;

    private function donation(Campaign $campaign, string $amount = '0.10', string $status = 'succeeded', string $currency = 'SDG'): void
    {
        DB::table('donations')->insert([
            'reference' => (string) Str::uuid(), 'entry_key' => bin2hex(random_bytes(32)),
            'campaign_id' => $campaign->id, 'amount' => $amount, 'currency' => $currency,
            'status' => $status, 'expires_at' => now()->addDay(), 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function test_empty_data_has_three_zero_metrics_without_shared_html_caching(): void
    {
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get('/'.$locale)->assertOk()->assertHeader('Cache-Control', 'no-store, private');
            $stats = $response->viewData('statistics');
            $this->assertSame('0.00', $stats->donationAmount);
            $this->assertSame(0, $stats->donationCount);
            $this->assertSame(0, $stats->completedCampaignCount);
            $response->assertSee('0.00 '.($locale === 'ar' ? 'ج.س' : 'SDG'));
        }
    }

    public function test_exact_lifetime_funding_excludes_other_statuses_and_ignores_stored_raised_total(): void
    {
        $campaign = Campaign::factory()->create(['raised_amount' => '999.00']);
        foreach (['0.10', '0.20', '9999999999999999.99', '9999999999999999.99'] as $amount) {
            $this->donation($campaign, $amount);
        }
        foreach (['pending', 'failed', 'cancelled', 'expired'] as $status) {
            $this->donation($campaign, '55.00', $status);
        }
        $stats = $this->get('/en')->assertOk()->viewData('statistics');
        $this->assertSame('20000000000000000.28', $stats->donationAmount);
        $this->assertSame(4, $stats->donationCount);
    }

    public function test_chunk_boundary_does_not_duplicate_or_skip_donations(): void
    {
        $campaign = Campaign::factory()->create();
        for ($i = 0; $i < 251; $i++) {
            $this->donation($campaign);
        }
        $stats = app(PublicHomepageStatisticsQuery::class)->generate();
        $this->assertSame('25.10', $stats->donationAmount);
        $this->assertSame(251, $stats->donationCount);
    }

    public static function malformed(): array
    {
        return [['0.00', 'SDG'], ['-1.00', 'SDG'], ['01.00', 'SDG'], ['1e2', 'SDG'], ['1.001', 'SDG'], ['<script>alert(1)</script>', 'SDG'], ['1.00', 'USD']];
    }

    #[DataProvider('malformed')]
    public function test_bad_succeeded_money_withholds_only_amount(string $amount, string $currency): void
    {
        $campaign = Campaign::factory()->completed()->create();
        // Simulate legacy corruption only in this transaction's disposable SQLite fixture.
        $this->assertSame('sqlite', DB::getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
        DB::statement('DROP TRIGGER donations_money_insert');
        $this->donation($campaign, $amount, currency: $currency);
        $this->donation($campaign, '2.00');
        foreach (['en' => 'Unavailable', 'ar' => 'غير متاح'] as $locale => $message) {
            $response = $this->get('/'.$locale)->assertOk()->assertSee($message)->assertDontSee('<script>alert(1)</script>', false);
            $stats = $response->viewData('statistics');
            $this->assertNull($stats->donationAmount);
            $this->assertSame(2, $stats->donationCount);
            $this->assertSame(1, $stats->completedCampaignCount);
        }
    }

    public function test_historical_donations_survive_unavailable_campaigns_and_categories(): void
    {
        $campaigns = [
            Campaign::factory()->create(), Campaign::factory()->paused()->create(),
            Campaign::factory()->active()->expired()->create(), Campaign::factory()->active()->trashed()->create(),
            Campaign::factory()->cancelled()->create(),
            Campaign::factory()->active()->create(['category_id' => Category::factory()->inactive()]),
            Campaign::factory()->active()->create(['category_id' => Category::factory()->trashed()]),
        ];
        foreach ($campaigns as $campaign) {
            $this->donation($campaign, '10.00');
        }
        $stats = app(PublicHomepageStatisticsQuery::class)->generate();
        $this->assertSame('70.00', $stats->donationAmount);
        $this->assertSame(7, $stats->donationCount);
    }

    public function test_completed_count_uses_public_visibility_and_preserves_expired_completion(): void
    {
        $this->freezeTime();
        Campaign::factory()->completed()->create();
        Campaign::factory()->completed()->expired()->create();
        Campaign::factory()->active()->create();
        Campaign::factory()->completed()->create(['published_at' => null]);
        Campaign::factory()->completed()->create(['published_at' => now()->addSecond()]);
        Campaign::factory()->completed()->trashed()->create();
        Campaign::factory()->completed()->create(['category_id' => Category::factory()->inactive()]);
        Campaign::factory()->completed()->create(['category_id' => Category::factory()->trashed()]);
        $this->assertSame(2, app(PublicHomepageStatisticsQuery::class)->generate()->completedCampaignCount);
    }

    public function test_queries_are_scalar_read_only_without_private_data_or_admin_authorization(): void
    {
        $campaign = Campaign::factory()->completed()->create();
        $this->donation($campaign);
        Gate::define('viewReports', function () {
            $this->fail('Public metrics must not authorize administrative reporting.');
        });
        $auditCount = DB::table('audit_logs')->count();
        DB::enableQueryLog();
        DB::flushQueryLog();
        try {
            $this->get('/en')->assertOk();
            $queries = DB::getQueryLog();
        } finally {
            DB::disableQueryLog();
        }
        $donationQueries = 0;
        foreach ($queries as $query) {
            $sql = strtolower($query['query']);
            $this->assertMatchesRegularExpression('/^select /', $sql);
            foreach (['payment_attempts', 'help_applications', 'aid_deliver', 'proof', 'audit_logs', 'donor_id', 'reference', 'entry_key', 'capability', 'time_zone', 'for update'] as $private) {
                $this->assertStringNotContainsString($private, $sql);
            }
            if (str_contains($sql, '"donations"')) {
                $donationQueries++;
                $this->assertMatchesRegularExpression('/^select "id", "amount", "currency" from "donations" where "status" = \?/', $sql);
                $this->assertSame('succeeded', $query['bindings'][0]);
                $this->assertStringContainsString('limit 250', $sql);
            }
        }
        $this->assertSame(1, $donationQueries);
        $this->assertSame($auditCount, DB::table('audit_logs')->count());
    }

    public static function drivers(): array
    {
        return [['mysql'], ['mariadb']];
    }

    #[DataProvider('drivers')]
    public function test_operational_connection_contract_leaves_session_untouched(string $driver): void
    {
        $campaign = Campaign::factory()->completed()->create();
        $this->donation($campaign, '2.50');
        $manager = DB::getFacadeRoot();
        $sqlite = $manager->connection();
        $connection = \Mockery::mock(Connection::class);
        $connection->shouldReceive('getDriverName')->once()->andReturn($driver);
        $connection->shouldReceive('transactionLevel')->once()->andReturn(0);
        $connection->shouldReceive('statement')->once()->with('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ')->andReturn(true);
        $connection->shouldReceive('transaction')->once()->andReturnUsing(fn ($callback) => $sqlite->transaction($callback));
        DB::shouldReceive('connection')->once()->andReturn($connection);
        DB::shouldReceive('table')->andReturnUsing(fn ($table) => $sqlite->table($table));
        try {
            $stats = app(PublicHomepageStatisticsQuery::class)->generate();
            $this->assertSame('2.50', $stats->donationAmount);
            $this->assertSame(1, $stats->donationCount);
            $this->assertSame(1, $stats->completedCampaignCount);
        } finally {
            DB::swap($manager);
        }
    }

    public function test_metric_output_is_escaped_outside_translation_attributes(): void
    {
        $response = $this->view('welcome', ['locale' => 'en', 'cases' => collect(), 'categories' => collect(), 'statistics' => new PublicHomepageStatistics('<img src=x onerror=alert(1)>', 1, 0)]);
        $response->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)->assertDontSee('<img src=x onerror=alert(1)>', false);
        preg_match('/<section id="statistics">(.*?)<\/section>/s', (string) $response, $matches);
        $this->assertStringNotContainsString('data-en=', $matches[1]);
        $this->assertStringNotContainsString('data-ar=', $matches[1]);
    }
}
