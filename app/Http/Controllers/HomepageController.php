<?php

namespace App\Http\Controllers;

use App\Services\PublicHomepageBatchQuery;
use App\Services\PublicHomepageStatisticsQuery;

class HomepageController extends Controller
{
    public function __invoke(PublicHomepageBatchQuery $query, PublicHomepageStatisticsQuery $statisticsQuery, string $locale = 'en')
    {
        $campaignPage = $query->campaigns($locale);
        $categoryPage = $query->categories($locale);
        $cases = $campaignPage->getCollection();
        $categories = $categoryPage->getCollection();
        $campaignCursor = $query->nextCursor($campaignPage, 'campaigns', $locale);
        $categoryCursor = $query->nextCursor($categoryPage, 'categories', $locale);
        $statistics = $statisticsQuery->generate();

        return response()->view('welcome', compact('cases', 'locale', 'categories', 'statistics', 'campaignCursor', 'categoryCursor'))
            ->header('Cache-Control', 'no-store, private');
    }
}
