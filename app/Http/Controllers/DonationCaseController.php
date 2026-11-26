<?php

namespace App\Http\Controllers;

use App\Enums\CampaignStatus;
use App\Models\Category;
use App\Services\CampaignImageService;
use App\Services\CampaignImpactInput;
use App\Services\DonationMoney;
use App\Services\PublicCampaignQuery;
use App\Services\PublicCompletionSummary;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DonationCaseController extends Controller
{
    private function visible(): Builder
    {
        return app(PublicCampaignQuery::class)->visible();
    }

    private function content(string $locale, bool $detail = false): Builder
    {
        return app(PublicCampaignQuery::class)->content($locale, $detail);
    }

    public function index(Request $request, string $locale)
    {
        $public = app(PublicCampaignQuery::class);
        $mode = $request->query->has('status') ? $request->query('status') : 'active';
        abort_unless(is_string($mode) && in_array($mode, ['active', 'completed'], true), 404);
        $query = $mode === 'completed' ? $public->completedContent($locale) : $public->donationContent($locale);
        $category = null;
        if ($request->query->has('category')) {
            $slug = $request->query('category');
            abort_unless(is_string($slug) && strlen($slug) <= 160 && preg_match('/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', $slug) === 1, 404);
            $category = Category::query()->active()->select(['id', 'slug', 'name_'.$locale])->where('slug', $slug)->firstOrFail();
            $query->where('category_id', $category->id);
        }
        $cases = ($mode === 'completed' ? $query->orderByDesc('completed_at')->orderByDesc('id') : $query->inPriorityOrder())->paginate(9);
        if ($request->query->has('status')) {
            $cases->appends(['status' => $mode]);
        }
        if ($category) {
            $cases->appends(['category' => $category->slug]);
        }
        $categories = Category::query()->active()->select(['id', 'slug', 'name_'.$locale])
            ->whereIn('id', ($mode === 'completed' ? $public->completed() : $public->acceptingDonations())->select('category_id'))->inDisplayOrder()->get();

        return view('cases.index', compact('cases', 'category', 'categories', 'locale', 'mode'));
    }

    public function show(string $locale, string $campaign)
    {
        $case = $this->content($locale, true)->where('slug', $campaign)->firstOrFail();
        if (DonationMoney::eligible($case) && app(PublicCampaignQuery::class)->acceptingDonations()->whereKey($case->id)->exists()) {
            return redirect()->route('donations.create', ['locale' => $locale, 'campaign' => $case->slug]);
        }

        if ($case->status === CampaignStatus::Completed) {
            $case = app(PublicCampaignQuery::class)->completionContent($locale, true)->where('slug', $campaign)->firstOrFail();
            $summary = app(PublicCompletionSummary::class)->forCampaign($case);
            $suggestions = app(PublicCampaignQuery::class)->donationContent($locale)->where('id', '<>', $case->id)
                ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$case->category_id])->inPriorityOrder()->limit(3)->get();

            return response()->view('cases.completed-show', compact('case', 'locale', 'summary', 'suggestions'))
                ->withHeaders($this->publicHeaders());
        }

        return view('cases.show', compact('case', 'locale'));
    }

    public function image(string $locale, string $campaign, CampaignImageService $images)
    {
        $visible = $this->visible()->select(['id', 'image_path'])->where('slug', $campaign)->firstOrFail();
        $image = $images->preview($visible);

        return response($image['content'], 200, ['Content-Type' => $image['mime'], 'X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'no-store, private', 'Pragma' => 'no-cache']);
    }

    public function impact(string $locale, string $campaign)
    {
        $case = app(PublicCampaignQuery::class)->impactContent($locale)->where('slug', $campaign)->firstOrFail();
        abort_unless($case->public_impact !== null && CampaignImpactInput::text($case->public_impact) === $case->public_impact, 404);
        $summary = app(PublicCompletionSummary::class)->forCampaign($case);

        return response()->view('cases.impact', compact('case', 'locale', 'summary'))->withHeaders($this->publicHeaders());
    }

    private function publicHeaders(): array
    {
        return ['Cache-Control' => 'no-store, private', 'Pragma' => 'no-cache', 'X-Content-Type-Options' => 'nosniff', 'Referrer-Policy' => 'no-referrer'];
    }
}
