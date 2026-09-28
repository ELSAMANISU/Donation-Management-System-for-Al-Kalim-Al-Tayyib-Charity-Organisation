<?php

namespace App\Services;

use App\Data\PublicHomepageStatistics;
use Illuminate\Support\Facades\DB;

final class PublicHomepageStatisticsQuery
{
    public function generate(): PublicHomepageStatistics
    {
        $connection = DB::connection();
        if (in_array($connection->getDriverName(), ['mysql', 'mariadb'], true)) {
            if ($connection->transactionLevel() !== 0) {
                throw new \RuntimeException('Public statistics snapshot unavailable.');
            }
            // Applies only to the next transaction, not the session. Leave timezone untouched.
            $connection->statement('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');
        }

        return $connection->transaction(function (): PublicHomepageStatistics {
            $amount = '0.00';
            $count = 0;
            DB::table('donations')->select(['id', 'amount', 'currency'])->where('status', 'succeeded')
                ->chunkById(250, function ($rows) use (&$amount, &$count): void {
                    foreach ($rows as $row) {
                        $count++;
                        $amount = ReportMoney::add($amount, ReportMoney::contribution($row->amount, $row->currency));
                    }
                });

            $completed = (new PublicCampaignQuery)->visible()->where('status', 'completed')->count();

            return new PublicHomepageStatistics($amount, $count, $completed);
        });
    }
}
