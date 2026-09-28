<?php

namespace App\Data;

final readonly class PublicHomepageStatistics
{
    public function __construct(
        public ?string $donationAmount,
        public int $donationCount,
        public int $completedCampaignCount,
    ) {}
}
