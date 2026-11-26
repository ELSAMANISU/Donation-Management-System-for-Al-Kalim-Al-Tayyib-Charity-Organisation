<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Pagination\Cursor;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class PublicHomepageBatchQuery
{
    public function __construct(private readonly PublicCampaignQuery $campaigns) {}

    public function categories(string $locale, ?Cursor $cursor = null): CursorPaginator
    {
        abort_unless(in_array($locale, ['en', 'ar'], true), 404);

        return Category::query()->active()
            ->select(array_unique(['id', 'slug', 'name_'.$locale, 'name_en', 'display_order']))
            ->whereIn('id', $this->campaigns->visible()->select('category_id'))
            ->inDisplayOrder()->cursorPaginate(8, ['*'], 'cursor', $cursor ?? '');
    }

    public function campaigns(string $locale, ?Cursor $cursor = null): CursorPaginator
    {
        return $this->campaigns->content($locale)->addSelect('priority')->inPriorityOrder()
            ->cursorPaginate(20, ['*'], 'cursor', $cursor ?? '');
    }

    public function nextCursor(CursorPaginator $page, string $kind, string $locale): ?string
    {
        $cursor = $page->nextCursor();

        return $cursor === null ? null : Crypt::encryptString(json_encode([
            'version' => 1, 'kind' => $kind, 'locale' => $locale, 'parameters' => $cursor->toArray(),
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
    }

    public function decodeCursor(string $token, string $kind, string $locale): Cursor
    {
        try {
            $data = json_decode(Crypt::decryptString($token), true, 8, JSON_THROW_ON_ERROR);
            $fields = $kind === 'categories' ? ['display_order', 'name_en', 'id'] : ['priority', 'published_at', 'id'];
            if (! is_array($data) || ($data['version'] ?? null) !== 1
                || ($data['kind'] ?? null) !== $kind || ($data['locale'] ?? null) !== $locale
                || ! is_array($parameters = $data['parameters'] ?? null)
                || array_keys($parameters) !== [...$fields, '_pointsToNextItems']
                || $parameters['_pointsToNextItems'] !== true
                || ! is_int($parameters['id']) || $parameters['id'] < 1
                || ! is_int($parameters[$fields[0]]) || ! is_string($parameters[$fields[1]])) {
                abort(422);
            }
            if ($kind === 'categories' && (mb_strlen($parameters['name_en']) > 255 || $parameters['name_en'] === '')) {
                abort(422);
            }
            if ($kind === 'campaigns' && preg_match('/\A\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\z/', $parameters['published_at']) !== 1) {
                abort(422);
            }
            unset($parameters['_pointsToNextItems']);

            return new Cursor($parameters, true);
        } catch (Throwable) {
            abort(422);
        }
    }
}
