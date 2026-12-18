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
        $original = config("homepage_categories.$category.original_path_hash");
        $photo = resource_path("images/categories/$category.webp");

        if ($original && hash('sha256', $record->image_path) === $original && is_file($photo)) {
            $image = ['content' => file_get_contents($photo), 'mime' => 'image/webp'];
        }

        return response($image['content'], 200, [
            'Content-Type' => $image['mime'],
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
            'Pragma' => 'no-cache',
        ]);
    }
}
