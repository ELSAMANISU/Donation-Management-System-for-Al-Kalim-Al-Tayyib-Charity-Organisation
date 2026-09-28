<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\PublicCampaignQuery;
use App\Services\PublicHomepageStatisticsQuery;

class HomepageController extends Controller
{
    public function __invoke(PublicCampaignQuery $query, PublicHomepageStatisticsQuery $statisticsQuery, string $locale = 'en')
    {
        $cases = $query->content($locale)->inPriorityOrder()->limit(4)->get();
        $categories = Category::query()->active()->select(['slug', 'name_'.$locale])
            ->whereIn('id', $query->visible()->select('category_id'))
            ->inDisplayOrder()->limit(6)->get();
        $statistics = $statisticsQuery->generate();

        return response()->view('welcome', compact('cases', 'locale', 'categories', 'statistics'))
            ->header('Cache-Control', 'no-store, private');
    }
}
