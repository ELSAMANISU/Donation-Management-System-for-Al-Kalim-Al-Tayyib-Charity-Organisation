<?php

namespace Tests\Feature\Donation;

use App\Models\Category;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageCategoryIconTest extends TestCase
{
    use RefreshDatabase;

    public function test_initial_and_batch_cards_use_safe_icons_and_localized_copy_without_campaigns(): void
    {
        $slugs = ['food-assistance', 'medical-assistance', 'education-support', 'shelter-and-housing',
            'clean-water', 'emergency-relief', 'family-and-orphan-care', 'livelihood-support', 'new-category'];
        foreach ($slugs as $index => $slug) {
            Category::factory()->create([
                'slug' => $slug, 'display_order' => $index,
                'image_path' => 'categories/unchanged-'.$index.'.png',
                'icon' => '<svg onload="alert(1)">UNTRUSTED_ICON</svg>',
                'name_en' => 'English '.$slug, 'name_ar' => 'العربية '.$slug,
            ]);
        }
        foreach (['en', 'ar'] as $locale) {
            $home = $this->get('/'.$locale)->assertOk();
            $this->assertCards($home->getContent(), array_slice($slugs, 0, 8), $locale);
            $batch = $this->get(route('home.categories.batch', [
                'locale' => $locale, 'cursor' => $home->viewData('categoryCursor'),
            ]), ['Accept' => 'application/json'])->assertOk();
            $this->assertCards($batch->json('html'), array_slice($slugs, 8), $locale);
        }
        foreach ($slugs as $index => $slug) {
            $this->assertSame('categories/unchanged-'.$index.'.png', Category::where('slug', $slug)->firstOrFail()->image_path);
        }
    }

    private function assertCards(string $html, array $expected, string $locale): void
    {
        $dom = new DOMDocument;
        @$dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        $xpath = new DOMXPath($dom);
        $cards = $xpath->query('//*[@data-carousel-key and contains(@class, "impact-tile")]');
        $this->assertCount(count($expected), $cards);
        $actual = [];
        foreach ($cards as $card) {
            $slug = $card->getAttribute('data-carousel-key');
            $actual[] = $slug;
            $icons = [
                'food-assistance' => 'utensils', 'medical-assistance' => 'heart-pulse',
                'education-support' => 'graduation-cap', 'shelter-and-housing' => 'house',
                'clean-water' => 'droplet', 'emergency-relief' => 'first-aid',
                'family-and-orphan-care' => 'heart', 'livelihood-support' => 'briefcase',
            ];
            $badge = $xpath->query('.//*[@data-category-icon]', $card)->item(0);
            $this->assertSame($icons[$slug] ?? 'community', $badge->getAttribute('data-category-icon'));
            $this->assertCount(2, $xpath->query('.//svg[@aria-hidden="true"]', $card));
            $this->assertCount(1, $xpath->query('.//a', $card));
            $link = $xpath->query('.//a', $card)->item(0);
            $this->assertSame(route('cases.index', ['locale' => $locale, 'category' => $slug]), $link->getAttribute('href'));
            $this->assertSame(($locale === 'ar' ? 'العربية ' : 'English ').$slug, $xpath->query('.//h3', $link)->item(0)->textContent);
            $key = isset($icons[$slug]) ? $slug : 'other';
            $this->assertSame(__('homepage_categories.descriptions.'.$key, [], $locale), $xpath->query('.//p', $link)->item(0)->textContent);
            $this->assertStringContainsString($locale === 'ar' ? 'استعرض الحملات' : 'Explore campaigns', $link->textContent);
            $image = $xpath->query('.//img', $card)->item(0);
            $this->assertSame(route('categories.image', ['locale' => $locale, 'category' => $slug]), $image->getAttribute('src'));
            $this->assertSame('', $image->getAttribute('alt'));
        }
        $this->assertSame($expected, $actual);
        $this->assertStringNotContainsString('UNTRUSTED_ICON', $html);
    }

    public function test_all_bundled_category_photos_are_distinct_landscape_webps(): void
    {
        $hashes = [];
        foreach (config('homepage_categories') as $slug => $design) {
            $path = resource_path("images/categories/$slug.webp");
            $this->assertFileExists($path);
            [$width, $height, $type] = getimagesize($path);
            $this->assertSame(IMAGETYPE_WEBP, $type);
            $this->assertGreaterThanOrEqual(1200, $width);
            $this->assertGreaterThanOrEqual(800, $height);
            $this->assertGreaterThan($height, $width);
            $hashes[] = hash_file('sha256', $path);
        }
        $this->assertCount(8, array_unique($hashes));
    }
}
