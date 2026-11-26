<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicHomepageBatchRequest;
use App\Services\PublicHomepageBatchQuery;
use Illuminate\Http\JsonResponse;

class HomepageBatchController extends Controller
{
    public function categories(PublicHomepageBatchRequest $request, string $locale, PublicHomepageBatchQuery $query): JsonResponse
    {
        return $this->batch($request, $locale, 'categories', $query);
    }

    public function campaigns(PublicHomepageBatchRequest $request, string $locale, PublicHomepageBatchQuery $query): JsonResponse
    {
        return $this->batch($request, $locale, 'campaigns', $query);
    }

    private function batch(PublicHomepageBatchRequest $request, string $locale, string $kind, PublicHomepageBatchQuery $query): JsonResponse
    {
        $cursor = $query->decodeCursor($request->validated('cursor'), $kind, $locale);
        $page = $query->{$kind}($locale, $cursor);
        $next = $query->nextCursor($page, $kind, $locale);
        $html = view('homepage.'.$kind, [$kind === 'categories' ? 'categories' : 'cases' => $page->getCollection(), 'locale' => $locale])->render();

        return response()->json(['html' => $html, 'next_cursor' => $next, 'has_more' => $next !== null])
            ->withHeaders(['Cache-Control' => 'no-store, private', 'Pragma' => 'no-cache', 'X-Content-Type-Options' => 'nosniff']);
    }
}
