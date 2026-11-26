<?php

namespace App\Services;

use App\Models\Campaign;
use Brick\Math\BigDecimal;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Throwable;

final class PublicCompletionSummary
{
    /** Public scalar data only; no identities, payment attempts or private delivery records. */
    public function forCampaign(Campaign $campaign): array
    {
        $raised = '0.00';
        $count = 0;
        $latest = null;
        $validTimes = true;
        DB::table('donations')->where('campaign_id', $campaign->id)->where('status', 'succeeded')
            ->select(['id', 'amount', 'currency', 'paid_at'])->chunkById(250, function ($rows) use (&$raised, &$count, &$latest, &$validTimes): void {
                foreach ($rows as $row) {
                    $count++;
                    $raised = ReportMoney::add($raised, ReportMoney::contribution($row->amount, $row->currency));
                    try {
                        $paid = $row->paid_at === null ? null : CarbonImmutable::parse($row->paid_at);
                        if ($paid === null || $paid->isFuture()) {
                            $validTimes = false;
                        } elseif ($latest === null || $paid->gt($latest)) {
                            $latest = $paid;
                        }
                    } catch (Throwable) {
                        $validTimes = false;
                    }
                }
            });
        $target = ReportMoney::stored((string) $campaign->getRawOriginal('target_amount'));
        $stored = ReportMoney::stored((string) $campaign->getRawOriginal('raised_amount'));
        $coherent = $campaign->completed_at !== null && ! $campaign->completed_at->isFuture()
            && $campaign->published_at !== null && $campaign->completed_at->gte($campaign->published_at)
            && $target !== null && $stored !== null && $raised !== null
            && BigDecimal::of($target)->isGreaterThan(0)
            && BigDecimal::of($target)->isEqualTo($stored) && BigDecimal::of($stored)->isEqualTo($raised);

        return ['count' => $count, 'latest' => $validTimes ? $latest : null,
            'target' => $coherent ? $target : null, 'raised' => $coherent ? $raised : null,
            'remaining' => $coherent ? '0.00' : null, 'coherent' => $coherent];
    }
}
