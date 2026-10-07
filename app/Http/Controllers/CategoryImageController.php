<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CategoryImageService;
use Illuminate\Http\Response;

class CategoryImageController extends Controller
{
    public function __invoke(string $locale, string $category, CategoryImageService $images): Response
    {
        $record = Category::query()->active()->select('image_path')->where('slug', $category)->firstOrFail();
        $image = $images->preview($record);

        return response($image['content'], 200, [
            'Content-Type' => $image['mime'],
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
            'Pragma' => 'no-cache',
        ]);
    }
}
