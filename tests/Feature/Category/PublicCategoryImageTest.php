<?php

namespace Tests\Feature\Category;

use App\Models\Category;
use App\Models\User;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicCategoryImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        config(['app.debug' => true]);
    }

    private function headers($response): void
    {
        $response->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Cache-Control', 'no-store, private')->assertHeader('Pragma', 'no-cache');
    }

    private function reject(Category $category): void
    {
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get(route('categories.image', ['locale' => $locale, 'category' => $category->slug]))
                ->assertNotFound()->assertContent('Not Found');
            $this->headers($response);
            if ($category->image_path) {
                $response->assertDontSee($category->image_path);
            }
        }
    }

    public function test_guests_receive_their_category_bytes_in_both_locales_and_all_supported_formats(): void
    {
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $extension) {
            $food = UploadedFile::fake()->image('food.'.$extension, 31, 23)->getContent();
            $medical = UploadedFile::fake()->image('medical.'.$extension, 41, 29)->getContent();
            $this->assertNotSame($food, $medical);
            foreach (['food' => $food, 'medical' => $medical] as $name => $bytes) {
                $path = 'categories/'.$name.'.'.$extension;
                Storage::disk('public')->put($path, $bytes);
                $category = Category::factory()->create(['name_en' => ucfirst($name).' Assistance', 'image_path' => $path]);
                foreach (['en', 'ar'] as $locale) {
                    $response = $this->get(route('categories.image', ['locale' => $locale, 'category' => $category->slug]))
                        ->assertOk()->assertContent($bytes)->assertDontSee($path)
                        ->assertHeader('Content-Type', match ($extension) {
                            'jpg', 'jpeg' => 'image/jpeg',
                            'png' => 'image/png',
                            'webp' => 'image/webp',
                        });
                    $this->headers($response);
                }
            }
        }
    }

    public function test_hidden_unknown_and_invalid_routes_fail_with_generic_protected_responses(): void
    {
        $this->reject(Category::factory()->inactive()->create());
        $this->reject(Category::factory()->trashed()->create());
        foreach (['/en/categories/unknown/image', '/fr/categories/unknown/image', '/en-US/categories/unknown/image', '/en/categories/bad_slug/image'] as $url) {
            $response = $this->get($url)->assertNotFound()->assertContent('Not Found');
            $this->headers($response);
        }
    }

    public function test_invalid_stored_images_fail_closed(): void
    {
        $valid = UploadedFile::fake()->image('valid.png', 20, 20)->getContent();
        $cases = [
            [null, null], ['categories/missing.png', null], ['../private.png', $valid],
            ['campaigns/foreign.png', $valid], ['categories/corrupt.png', 'not an image'],
            ['categories/mismatch.jpg', $valid], ['categories/large.png', str_repeat('x', 5 * 1024 * 1024 + 1)],
            ['categories/wide.png', UploadedFile::fake()->image('wide.png', 8001, 1)->getContent()],
            ['categories/tall.png', UploadedFile::fake()->image('tall.png', 1, 8001)->getContent()],
            ['categories/truncated.png', substr($valid, 0, 40)],
        ];
        foreach ($cases as [$path, $bytes]) {
            if ($bytes !== null && Category::isManagedImagePath($path)) {
                Storage::disk('public')->put($path, $bytes);
            }
            $this->reject(Category::factory()->create(['image_path' => $path]));
        }
    }

    public function test_unreadable_storage_never_exposes_diagnostics(): void
    {
        $category = Category::factory()->create(['image_path' => 'categories/unreadable.png']);
        $disk = \Mockery::mock(FilesystemAdapter::class);
        $disk->shouldReceive('exists')->with($category->image_path)->andReturn(true);
        $disk->shouldReceive('size')->with($category->image_path)->andReturn(100);
        $disk->shouldReceive('get')->with($category->image_path)->andThrow(new \RuntimeException('SECRET STORAGE PATH'));
        Storage::shouldReceive('disk')->with('public')->andReturn($disk);
        $this->reject($category);
    }

    public function test_request_parameters_cannot_select_another_file(): void
    {
        $bytes = UploadedFile::fake()->image('own.png')->getContent();
        Storage::disk('public')->put('categories/own.png', $bytes);
        $category = Category::factory()->create(['image_path' => 'categories/own.png']);
        $this->get('/en/categories/'.$category->slug.'/image?path=../secret&disk=local&filename=foreign.png')
            ->assertOk()->assertContent($bytes);
    }

    public function test_admin_replacement_and_removal_are_visible_without_stale_caching(): void
    {
        $admin = User::factory()->admin()->create();
        $path = 'categories/original.png';
        Storage::disk('public')->put($path, UploadedFile::fake()->image('original.png')->getContent());
        config(['homepage_categories.food-assistance.original_path_hash' => hash('sha256', $path)]);
        $category = Category::factory()->create(['slug' => 'food-assistance', 'image_path' => $path]);
        $this->get('/en/categories/food-assistance/image')->assertOk()->assertHeader('Content-Type', 'image/webp')
            ->assertContent(file_get_contents(resource_path('images/categories/food-assistance.webp')));

        foreach ([21, 37] as $width) {
            $file = UploadedFile::fake()->image('upload.png', $width, 20);
            $bytes = $file->getContent();
            $this->actingAs($admin)->patch(route('admin.categories.image.update', $category), ['image' => $file])->assertRedirect();
            $this->app['auth']->forgetGuards();
            foreach (['en', 'ar'] as $locale) {
                $response = $this->get('/'.$locale.'/categories/'.$category->slug.'/image')->assertOk()->assertContent($bytes);
                $this->headers($response);
            }
        }
        $this->actingAs($admin)->delete(route('admin.categories.image.destroy', $category))->assertRedirect();
        $this->reject($category->fresh());
    }
}
