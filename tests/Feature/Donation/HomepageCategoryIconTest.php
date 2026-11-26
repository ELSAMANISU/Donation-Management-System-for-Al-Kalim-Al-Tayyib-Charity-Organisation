<?php

namespace Tests\Feature\Donation;

use App\Models\Campaign;
use App\Models\Category;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageCategoryIconTest extends TestCase
{
    use RefreshDatabase;

    public function test_initial_and_batch_cards_have_no_icons_and_preserve_images_and_localized_text(): void
    {
        $slugs = ['food-assistance', 'medical-assistance', 'education-support', 'shelter-and-housing',
            'clean-water', 'emergency-relief', 'family-and-orphan-care', 'livelihood-support', 'new-category'];
        foreach ($slugs as $index => $slug) {
            $category = Category::factory()->create([
                'slug' => $slug, 'display_order' => $index,
                'image_path' => 'categories/unchanged-'.$index.'.png',
                'icon' => '<svg onload="alert(1)">UNTRUSTED_ICON</svg>',
                'name_en' => 'English '.$slug, 'name_ar' => 'العربية '.$slug,
            ]);
            Campaign::factory()->active()->create(['category_id' => $category->id]);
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
            $this->assertCount(0, $xpath->query('.//svg | .//i | .//*[@data-category-icon or contains(@class, "impact-tile-icon")]', $card));
            $overlay = $xpath->query('.//*[@class="impact-tile-overlay"]', $card)->item(0);
            $children = $xpath->query('./*', $overlay);
            $this->assertCount(2, $children);
            $this->assertSame('impact-tile-title', $children->item(0)->getAttribute('class'));
            $this->assertSame(($locale === 'ar' ? 'العربية ' : 'English ').$slug, $children->item(0)->textContent);
            $this->assertSame('impact-tile-desc', $children->item(1)->getAttribute('class'));
            $this->assertSame($locale === 'ar' ? 'استعرض الحملات المنشورة' : 'View published campaigns', $children->item(1)->textContent);
            $image = $xpath->query('.//img', $card)->item(0);
            $this->assertSame(route('categories.image', ['locale' => $locale, 'category' => $slug]), $image->getAttribute('src'));
            $this->assertSame('', $image->getAttribute('alt'));
        }
        $this->assertSame($expected, $actual);
        $this->assertStringNotContainsString('UNTRUSTED_ICON', $html);
    }

    public function test_overlay_centers_remaining_text_without_reserved_icon_space(): void
    {
        $template = file_get_contents(resource_path('views/welcome.blade.php'));
        $this->assertStringNotContainsString('.impact-tile-icon', $template);
        $this->assertMatchesRegularExpression('/\.impact-tile-overlay\s*\{[^}]*display:\s*flex;[^}]*flex-direction:\s*column;[^}]*align-items:\s*center;[^}]*justify-content:\s*center;/s', $template);
        $this->assertFileDoesNotExist(resource_path('views/homepage/category-icon.blade.php'));
    }
}
