<?php

namespace Tests\Feature\Donation;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HomepageContentTest extends TestCase
{
    use RefreshDatabase;

    private function dom(string $html): DOMXPath
    {
        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return new DOMXPath($dom);
    }

    public function test_public_header_preserves_localized_destinations_and_account_controls(): void
    {
        foreach (['en' => ['How It Works', 'Categories'], 'ar' => ['آلية العمل', 'الفئات']] as $locale => $labels) {
            $page = $this->get(route('home.localized', $locale))->assertOk();
            $dom = $this->dom($page->getContent());
            $nav = '//*[@id="mainNav"]';
            $links = $dom->query($nav.'//ul//a');
            $this->assertSame([route('home.localized', $locale), '#donationCases', '#services', '#impactAreas', '#reviews'],
                array_map(fn ($link) => $link->getAttribute('href'), iterator_to_array($links)));
            $this->assertSame($labels, [trim($links->item(2)->textContent), trim($links->item(3)->textContent)]);
            $this->assertCount(1, $dom->query($nav.'//a[@class="navbar-brand"]//svg[@aria-hidden="true"]'));
            $this->assertSame($dom->query('//*[@id="cf-hand"]')->item(0)->getAttribute('d'), $dom->query('//*[@id="nav-hand"]')->item(0)->getAttribute('d'));
            $this->assertSame(route('home.localized', $locale), $dom->query($nav.'//a[@class="navbar-brand"]')->item(0)->getAttribute('href'));
            $this->assertCount(1, $dom->query($nav.'//span[@class="public-nav-indicator"][@aria-hidden="true"]'));

            $actions = $dom->query($nav.'//div[@class="public-nav-actions"]/a');
            $this->assertSame([route('login'), route('register'), '#donationCases'],
                array_map(fn ($link) => $link->getAttribute('href'), iterator_to_array($actions)));
            $this->assertCount(0, $dom->query('//*[@id="userSidebar"]'));
            $this->assertSame('btn'.strtoupper($locale), $dom->query($nav.'//button[@aria-pressed="true"]')->item(0)->getAttribute('id'));
            $this->assertSame("setLang('$locale')", $dom->query($nav.'//button[@aria-pressed="true"]')->item(0)->getAttribute('onclick'));
        }

        $user = User::factory()->user()->create();
        $dom = $this->dom($this->actingAs($user)->get('/ar')->assertOk()->getContent());
        $this->assertCount(1, $dom->query('//*[@id="mainNav"]//button[@data-bs-toggle="offcanvas"][@data-bs-target="#userSidebar"]'));
        $this->assertCount(1, $dom->query('//*[@id="mainNav"]//div[@class="public-nav-actions"]/a'));
        $sidebar = $dom->query('//*[@id="userSidebar"]//a');
        $this->assertSame([route('donations.index', 'ar'), route('help-applications.index'), route('profile.edit'), route('logout')],
            array_map(fn ($link) => $link->getAttribute('href'), iterator_to_array($sidebar)));
        $form = $dom->query('//*[@id="sidebar-logout-form"]')->item(0);
        $this->assertSame('POST', $form->getAttribute('method'));
        $this->assertSame(route('logout'), $form->getAttribute('action'));
        $this->assertCount(1, $dom->query('.//input[@name="_token"]', $form));
    }

    public function test_approved_localized_content_and_existing_visual_classes(): void
    {
        $copy = [
            'en' => ['ltr', 'Al-Kalim Al-Tayyib Donation Platform', 'Sudan', 'How the Platform Works', 'Explore assistance campaigns', 'Make a donation', 'Follow progress and published impact', 'Academic sandbox — no real money transfer occurred.', 'Connecting donors with families across Sudan.'],
            'ar' => ['rtl', 'جمعية الكلم الطيب الخيرية', 'السودان', 'كيف تعمل المنصة؟', 'استعرض حملات المساعدة', 'قدّم تبرعًا', 'تابع التقدم والأثر المنشور', 'بيئة أكاديمية تجريبية — لم يحدث أي تحويل مالي حقيقي.', 'نربط المتبرعين بالأسر في مختلف أنحاء السودان.'],
        ];
        foreach ($copy as $locale => [$dir, $name, $location, $heading, $first, $second, $third, $disclosure, $description]) {
            $response = $this->get('/'.$locale)->assertOk()->assertSee('lang="'.$locale.'" dir="'.$dir.'"', false);
            $dom = $this->dom($response->getContent());
            $this->assertSame($name, $dom->query('//title')->item(0)->textContent);
            foreach ([$name, $location, $description] as $text) {
                $this->assertStringContainsString($text, $dom->query('//footer')->item(0)->textContent);
            }
            foreach ([$heading, $first, $second, $third] as $text) {
                $this->assertStringContainsString($text, $dom->query('//*[@id="services"]')->item(0)->textContent);
            }
            $response->assertDontSee($disclosure);
            $this->assertCount(3, $dom->query('//*[@class="service-card"]'));
            $this->assertCount(0, $dom->query('//*[@class="stat-item"]'));
            foreach (['hero-overlay', 'hero-content', 'service-icon', 'service-title', 'service-desc', 'section-divider', 'fade-up', 'footer-about'] as $class) {
                $response->assertSee($class);
            }
            $response->assertSee('--primary:       #63C1E7', false)->assertSee('--accent:        #198754', false)->assertSee('--navy:          #0d2b45', false);
            foreach (['education', 'clean-water', 'food-assistance'] as $photo) {
                $path = 'images/hero/'.$photo.'.webp';
                $response->assertSee(asset($path));
                $this->assertSame(IMAGETYPE_WEBP, getimagesize(public_path($path))[2]);
            }
            $response->assertSee("window.location.assign('/' + lang)", false)->assertSee('bootstrap.rtl.min.css');
        }
    }

    public function test_homepage_browsing_order_messages_destinations_and_accessible_hero(): void
    {
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get('/'.$locale)->assertOk();
            $dom = $this->dom($response->getContent());
            $response->assertSeeInOrder(['id="mainNav"', 'id="heroCarousel"', 'id="platformMessage"',
                '<section id="donationCases">', 'campaigns-directory-action', '<section id="publishedImpact"',
                '<section id="impactAreas">', '<section id="mission"', '<section id="reviews"', '<section id="services">', '<footer class="charity-footer">'], false);
            $verse = $dom->query('//*[@id="platformMessage"]/p[@lang="ar" and @dir="rtl"]')->item(0);
            $this->assertSame('﴿وَأَحْسِنُوا إِنَّ اللَّهَ يُحِبُّ الْمُحْسِنِينَ﴾', $verse->textContent);
            $this->assertSame($locale === 'ar' ? 'حالات التبرع' : 'Donation Cases', $dom->query('//*[@id="donationCases"]//h2[@class="visually-hidden"]')->item(0)->textContent);
            $this->assertCount(0, $dom->query('//*[@id="donationCases"]//*[contains(@class, "section-intro")]'));
            $this->assertSame(route('cases.index', ['locale' => $locale]), $dom->query('//*[contains(@class,"campaigns-directory-action")]//a')->item(0)->getAttribute('href'));
            $banner = $dom->query('//*[@id="publishedImpact"]')->item(0);
            $this->assertSame($locale === 'ar' ? 'أثر العطاء' : 'The Impact of Giving', $dom->query('.//h2', $banner)->item(0)->textContent);
            $this->assertCount(1, $dom->query('.//p', $banner));
            $this->assertSame($locale === 'ar' ? 'عطاؤك يصنع الفرق ويزرع الأمل في نفوس المحتاجين.' : 'Your generosity makes a difference and brings hope to those who need it most.', $dom->query('.//p', $banner)->item(0)->textContent);
            $this->assertSame(route('cases.index', ['locale' => $locale, 'status' => 'completed']), $dom->query('.//a', $banner)->item(0)->getAttribute('href'));
            $this->assertSame($locale === 'ar' ? 'استعرض أثر التبرعات' : 'View published impact', trim($dom->query('.//a', $banner)->item(0)->textContent));
            $this->assertCount(3, $dom->query('//*[@id="heroCarousel"]//*[@data-hero-slide and @aria-label]'));
            $this->assertCount(3, $dom->query('//*[@id="heroCarousel"]//a[@href="#mission"]'));
            $this->assertCount(3, $dom->query('//*[@id="heroCarousel"]//a[@href="'.route('cases.index', $locale).'"]'));
            $this->assertCount(2, $dom->query('//*[@id="heroCarousel"]//*[@inert]'));
            $this->assertCount(1, $dom->query('//link[@rel="preload" and @as="image" and @href="'.asset('images/hero/education.webp').'"]'));
            foreach (__('hero.slides', [], $locale) as $slide) {
                foreach ($slide as $line) {
                    $response->assertSee($line);
                }
            }
            $this->assertCount(1, $dom->query('//*[@id="heroCarousel"]//button[@data-hero-playback and @aria-controls="heroCarousel"]'));
            $this->assertCount(3, $dom->query('//*[@id="heroCarousel"]//img[@alt]'));
            $this->assertCount(0, $dom->query('//*[@id="heroCarousel"][@data-bs-ride] | //a[contains(@href,"/admin")] | //*[@id="quranSep"]'));
            $styles = file_get_contents(public_path('css/homepage-hero.css'));
            $this->assertStringContainsString('clamp(420px, 55vh, 550px)', $styles);
            $this->assertStringNotContainsString('100vh', $styles);
            $response->assertSee(asset('css/homepage-hero.css'))->assertDontSee('max(580px, 100vh)', false)->assertSee('@media (prefers-reduced-motion: reduce)', false)
                ->assertSee('data-wide-page-size="5"', false)->assertSee('object-fit: cover;', false);
        }
    }

    public function test_fictional_claims_controls_and_placeholder_links_are_removed(): void
    {
        $response = $this->get('/en')->assertOk();
        foreach (['Our Specialised Services', 'Zakāt Calculation', 'Adahi', 'Gift Donations', 'Monthly Sponsorship', 'Emergency Relief Parcels', 'Corporate Partnerships', '18,500', 'Countries Served', 'Direct Beneficiaries', 'Completed Projects', '#partners', 'partner-logo', 'scrollPartners', 'Mercy Foundation', 'Goodness Fund', 'Dev Bank', 'Crescent Authority', 'Namaa Foundation', 'Ihsan League', 'Giving Society', 'Hope Centre', 'newsletter', 'social-btn', 'fa-brands', 'fa-phone', 'fa-envelope', 'WhatsApp', 'Messenger', 'info@alkalimah.org', '+966', 'Khartoum', 'Africa and beyond', 'Thousands of Lives', 'graduation project', 'href="#"'] as $removed) {
            $response->assertDontSee($removed, false);
        }
        $dom = $this->dom($response->getContent());
        $this->assertCount(0, $dom->query('//footer//input | //footer//button[not(@aria-controls or @class="cf-top")] | //*[@id="partners"]'));
        $this->assertCount(0, $dom->query('//*[@id="statistics"]'));
    }

    public function test_mission_shows_the_approved_photo_four_values_and_localized_active_directory(): void
    {
        $photo = public_path('images/homepage/mission-volunteer.png');
        $this->assertSame([761, 919, IMAGETYPE_PNG], array_slice(getimagesize($photo), 0, 3));

        foreach (['en', 'ar'] as $locale) {
            $dom = $this->dom($this->get('/'.$locale)->assertOk()->getContent());
            $section = $dom->query('//section[@id="mission"]')->item(0);
            $this->assertNotNull($section);
            $this->assertSame('impactAreas', $dom->query('preceding-sibling::section[1]', $section)->item(0)->getAttribute('id'));
            $this->assertSame('reviews', $dom->query('following-sibling::section[1]', $section)->item(0)->getAttribute('id'));
            $this->assertSame(asset('images/homepage/mission-volunteer.png'), $dom->query('.//img', $section)->item(0)->getAttribute('src'));
            $this->assertCount(4, $dom->query('.//li//svg[@aria-hidden="true"]', $section));
            $this->assertCount(4, $dom->query('.//li//strong', $section));
            $this->assertSame($locale === 'ar' ? 'أينما كانوا' : 'wherever they are', $dom->query('.//h2/span', $section)->item(0)->textContent);
            $this->assertSame('2050', $section->getAttribute('data-reveal-duration'));
            $this->assertSame(route('cases.index', ['locale' => $locale]), $dom->query('.//li[1]/a', $section)->item(0)->getAttribute('href'));
            $this->assertCount(1, $dom->query('.//li[2]/button[@aria-controls="mission-privacy"]', $section));
            $this->assertSame('#impactAreas', $dom->query('.//li[3]/a', $section)->item(0)->getAttribute('href'));
            $this->assertSame(route('cases.index', ['locale' => $locale, 'status' => 'completed']), $dom->query('.//li[4]/a', $section)->item(0)->getAttribute('href'));
            $dialog = $dom->query('.//dialog[@id="mission-privacy"]', $section)->item(0);
            foreach (['aria-labelledby' => 'privacy_title', 'aria-describedby' => 'privacy_text'] as $attribute => $key) {
                $this->assertSame(__('mission.'.$key, [], $locale), $dom->query('.//*[@id="'.$dialog->getAttribute($attribute).'"]', $dialog)->item(0)->textContent);
            }
            $link = $dom->query('.//a[@class="mission-action"]', $section)->item(0);
            $this->assertSame(route('cases.index', ['locale' => $locale]), $link->getAttribute('href'));
            $this->assertSame($locale === 'ar' ? 'استعرض الحملات' : 'Explore campaigns', $link->textContent);
        }
    }

    public function test_footer_only_links_active_causes_and_configured_social_profiles(): void
    {
        $slugs = ['food-assistance', 'medical-assistance', 'education-support', 'clean-water'];
        foreach ($slugs as $slug) {
            Category::factory()->create(['slug' => $slug, 'is_active' => true]);
        }
        foreach (['en', 'ar'] as $locale) {
            $dom = $this->dom($this->get('/'.$locale)->assertOk()->getContent());
            $this->assertCount(5, $dom->query('//footer//div[@class="cf-grid"]/div'));
            $this->assertCount(0, $dom->query('//footer//div[@class="cf-social"]/a'));
            $this->assertCount(1, $dom->query('//footer//button[@aria-controls="mission-privacy"]'));
            foreach ($slugs as $slug) {
                $url = route('cases.index', ['locale' => $locale, 'category' => $slug]);
                $this->assertCount(1, $dom->query('//footer//a[@href="'.$url.'"]'));
                $this->get($url)->assertOk();
            }
        }
        Category::where('slug', 'clean-water')->update(['is_active' => false]);
        config(['footer.social.Facebook' => 'https://example.org/charity']);
        $dom = $this->dom($this->get('/en')->assertOk()->getContent());
        $this->assertCount(0, $dom->query('//footer//a[contains(@href, "category=clean-water")]'));
        $this->assertCount(1, $dom->query('//footer//a[@href="https://example.org/charity"]'));
    }

    public function test_footer_and_public_navigation_have_real_localized_destinations(): void
    {
        foreach (['en', 'ar'] as $locale) {
            $dom = $this->dom($this->get('/'.$locale)->assertOk()->getContent());
            $allowed = [route('home.localized', 'en'), route('home.localized', 'ar'), '#mission', route('cases.index', ['locale' => $locale, 'status' => 'completed']), route('cases.index', ['locale' => $locale]), route('login'), route('register'), '#services', '#impactAreas', '#reviews'];
            foreach ($dom->query('//footer//a') as $link) {
                $href = $link->getAttribute('href');
                $this->assertContains($href, $allowed);
                if (str_starts_with($href, '#')) {
                    $this->assertCount(1, $dom->query('//*[@id="'.substr($href, 1).'"]'));
                } else {
                    $this->get($href)->assertOk();
                }
            }
            foreach ($dom->query('//a[starts-with(@href, "#")]') as $link) {
                $this->assertCount(1, $dom->query('//*[@id="'.substr($link->getAttribute('href'), 1).'"]'));
            }
        }
    }

    public function test_categories_are_active_localized_escaped_and_link_to_valid_filters(): void
    {
        $first = Category::factory()->atPosition(-1)->create(['name_en' => '<img src=x onerror=alert(1)>', 'name_ar' => 'فئة منشورة']);
        Campaign::factory()->active()->create(['category_id' => $first->id]);
        for ($i = 0; $i < 7; $i++) {
            Campaign::factory()->active()->create();
        }
        foreach ([Category::factory()->inactive()->create(), Category::factory()->trashed()->create()] as $hidden) {
            Campaign::factory()->active()->create(['category_id' => $hidden->id]);
        }
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get('/'.$locale)->assertOk();
            $categories = $response->viewData('categories');
            $this->assertCount(8, $categories);
            $dom = $this->dom($response->getContent());
            $links = $dom->query('//*[@id="impactAreas"]//a');
            $this->assertCount(8, $links);
            foreach ($categories as $category) {
                $this->assertSame(array_values(array_unique(['id', 'slug', 'name_'.$locale, 'name_en', 'display_order'])), array_keys($category->getAttributes()));
            }
            foreach ($links as $link) {
                parse_str(parse_url($link->getAttribute('href'), PHP_URL_QUERY), $query);
                $category = Category::where('slug', $query['category'])->sole();
                $image = $dom->query('.//img', $link)->item(0);
                $this->assertSame(route('categories.image', ['locale' => $locale, 'category' => $category->slug]), $image->getAttribute('src'));
                $this->assertSame('', $image->getAttribute('alt'));
                $this->assertSame('this.onerror=null; this.hidden=true;', $image->getAttribute('onerror'));
                $this->assertTrue($category->is_active);
                $this->assertNull($category->deleted_at);
                $this->get($link->getAttribute('href'))->assertOk();
            }
            $response->assertDontSee('<img src=x onerror=alert(1)>', false);
            if ($locale === 'en') {
                $response->assertSee('&lt;img src=x onerror=alert(1)&gt;', false);
            }
        }
    }

    public function test_category_images_remain_associated_through_order_names_and_visibility_changes(): void
    {
        Storage::fake('public');
        $bytes = UploadedFile::fake()->image('medical.png', 32, 24)->getContent();
        Storage::disk('public')->put('categories/medical.png', $bytes);
        $food = Category::factory()->create(['slug' => 'food-assistance', 'name_en' => 'Food Assistance', 'display_order' => 0, 'image_path' => 'categories/missing.png']);
        $medical = Category::factory()->create(['slug' => 'medical-assistance', 'name_en' => 'Medical Assistance', 'display_order' => 1, 'image_path' => 'categories/medical.png']);
        $foodCampaign = Campaign::factory()->active()->create(['category_id' => $food->id]);
        Campaign::factory()->active()->create(['category_id' => $medical->id]);
        $check = function (array $expected) use ($medical, $bytes): void {
            foreach (['en', 'ar'] as $locale) {
                $response = $this->get('/'.$locale)->assertOk();
                $this->assertSame($expected, $response->viewData('categories')->pluck('slug')->all());
                $dom = $this->dom($response->getContent());
                $links = $dom->query('//*[@id="impactAreas"]//a');
                $this->assertCount(count($expected), $links);
                foreach ($links as $index => $link) {
                    $slug = $expected[$index];
                    $this->assertSame(route('cases.index', ['locale' => $locale, 'category' => $slug]), $link->getAttribute('href'));
                    $image = $dom->query('.//img', $link)->item(0);
                    $this->assertSame(route('categories.image', ['locale' => $locale, 'category' => $slug]), $image->getAttribute('src'));
                    $this->assertSame('', $image->getAttribute('alt'));
                    $this->assertSame('this.onerror=null; this.hidden=true;', $image->getAttribute('onerror'));
                    $category = Category::where('slug', $slug)->sole();
                    $this->assertStringContainsString($category->{'name_'.$locale}, $link->textContent);
                    $result = $this->get($image->getAttribute('src'));
                    if ($slug === $medical->slug) {
                        $result->assertOk()->assertContent($bytes);
                    } else {
                        $result->assertNotFound();
                    }
                }
                $response->assertDontSee('photo-1584820927498-cfe5211fd8bf');
                $response->assertSee('background: linear-gradient(135deg, var(--primary), var(--navy));', false);
            }
        };
        $check([$food->slug, $medical->slug]);
        $food->forceFill(['display_order' => 2])->save();
        $check([$medical->slug, $food->slug]);
        $food->forceFill(['display_order' => 1, 'name_en' => 'A renamed food', 'name_ar' => 'Renamed Arabic food'])->save();
        $check([$food->slug, $medical->slug]);
        $medical->forceFill(['name_en' => 'A renamed food', 'name_ar' => 'Renamed Arabic medical'])->save();
        $check([$food->slug, $medical->slug]);
        $food->forceFill(['is_active' => false])->save();
        $check([$medical->slug]);
        $food->forceFill(['is_active' => true])->save();
        $foodCampaign->forceFill(['expires_at' => now()->subDay()])->save();
        $check([$food->slug, $medical->slug]);
        $foodCampaign->forceFill(['status' => 'completed'])->save();
        $check([$food->slug, $medical->slug]);
        $foodCampaign->delete();
        $check([$food->slug, $medical->slug]);
        $food->delete();
        $check([$medical->slug]);
        $food->restore();
        $check([$food->slug, $medical->slug]);
    }

    #[DataProvider('carouselCategoryCounts')]
    public function test_category_carousel_capacity_order_eligibility_and_progressive_markup(int $count): void
    {
        $eligible = [];
        for ($i = 0; $i < $count; $i++) {
            $category = Category::factory()->create(['display_order' => $i % 3, 'name_en' => $i % 2 ? 'B category' : 'A category', 'name_ar' => 'Arabic category '.($count - $i)]);
            $eligible[] = $category;
            Campaign::factory()->active()->create(['category_id' => $category->id]);
        }
        usort($eligible, fn ($a, $b) => ($a->display_order <=> $b->display_order) ?: strcmp($a->name_en, $b->name_en) ?: ($a->id <=> $b->id));
        $inactive = Category::factory()->inactive()->create();
        $deleted = Category::factory()->trashed()->create();
        Campaign::factory()->active()->create(['category_id' => $inactive->id]);
        Campaign::factory()->active()->create(['category_id' => $deleted->id]);
        foreach (['en', 'ar'] as $locale) {
            $response = $this->get('/'.$locale)->assertOk();
            $expected = array_slice(array_column($eligible, 'slug'), 0, 8);
            $this->assertSame($expected, $response->viewData('categories')->pluck('slug')->all());
            $dom = $this->dom($response->getContent());
            $root = $dom->query('//*[@id="impactAreas"]//*[@data-home-carousel]')->item(0);
            $this->assertSame('8', $root->getAttribute('data-page-size'));
            $this->assertSame('8', $root->getAttribute('data-step'));
            $cards = $dom->query('.//*[@data-carousel-item]', $root);
            $this->assertCount(min(8, $count), $cards);
            $this->assertCount(min(8, $count), array_slice(iterator_to_array($cards), 0, 8));
            $groups = [];
            foreach ($cards as $index => $card) {
                $this->assertFalse($card->hasAttribute('hidden'));
                $link = $dom->query('.//a', $card)->item(0);
                $this->assertSame(route('cases.index', ['locale' => $locale, 'category' => $expected[$index]]), $link->getAttribute('href'));
                $this->assertSame(route('categories.image', ['locale' => $locale, 'category' => $expected[$index]]), $dom->query('.//img', $card)->item(0)->getAttribute('src'));
                $groups[intdiv($index, 8)][] = $expected[$index];
            }
            $this->assertSame(array_chunk($expected, 8), $groups);
            foreach ([$inactive, $deleted] as $hidden) {
                $this->assertNotContains($hidden->slug, $response->viewData('categories')->pluck('slug')->all());
            }
            $buttons = $dom->query('.//button', $root);
            $this->assertCount(2, $buttons);
            foreach ($buttons as $button) {
                $this->assertSame('button', $button->getAttribute('type'));
                $this->assertTrue($button->hasAttribute('hidden'));
                $this->assertSame('homepage-category-track', $button->getAttribute('aria-controls'));
                $this->assertStringContainsString(' / ', $button->getAttribute('aria-label'));
            }
            $this->assertCount(1, $dom->query('//script[contains(@src,"guest-reveal.js") and @defer]'));
            $this->assertCount(0, $dom->query('//*[@data-reveal]'));
        }
    }

    public static function carouselCategoryCounts(): array
    {
        return ['none' => [0], 'fewer than eight' => [3], 'exactly eight' => [8], 'multiple pages' => [18]];
    }

    public function test_empty_categories_offer_unfiltered_campaigns_and_private_sidebar_is_preserved(): void
    {
        $response = $this->get('/en')->assertOk();
        $this->assertCount(0, $response->viewData('categories'));
        $dom = $this->dom($response->getContent());
        $this->assertSame(route('cases.index', ['locale' => 'en']), $dom->query('//*[@id="impactAreas"]//a')->item(0)->getAttribute('href'));
        $user = User::factory()->create();
        $html = $this->actingAs($user)->get('/en')->assertOk()->assertSee($user->email)->getContent();
        $footer = $this->dom($html)->query('//footer')->item(0)->textContent;
        $this->assertStringNotContainsString($user->email, $footer);
        $this->assertStringNotContainsString('Login', $footer);
        $this->assertStringNotContainsString('Register', $footer);
    }
}
