<?php

namespace Tests\Feature\Donation;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_approved_localized_content_and_existing_visual_classes(): void
    {
        $copy = [
            'en' => ['ltr', 'Al-Kalim Al-Tayyib Donation Platform', 'Riyadh, Saudi Arabia', 'How the Platform Works', 'Explore assistance campaigns', 'Make a donation', 'Follow progress and published impact', 'Academic sandbox — no real money transfer occurred.', 'Al-Kalim Al-Tayyib Donation Platform is a humanitarian platform dedicated to organizing donation campaigns, supporting families in need, and following the delivery of assistance through a clear and reliable process that protects beneficiaries’ privacy and dignity.'],
            'ar' => ['rtl', 'جمعية الكلم الطيب الخيرية', 'الرياض، المملكة العربية السعودية', 'كيف تعمل المنصة؟', 'استعرض حملات المساعدة', 'قدّم تبرعًا', 'تابع التقدم والأثر المنشور', 'بيئة أكاديمية تجريبية — لم يحدث أي تحويل مالي حقيقي.', 'جمعية الكلم الطيب الخيرية منصة إنسانية تهدف إلى تنظيم حملات التبرع، ودعم الأسر المحتاجة، ومتابعة وصول المساعدات بطريقة واضحة وموثوقة تحفظ خصوصية المستفيدين وكرامتهم.'],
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
            $this->assertStringContainsString($disclosure, $dom->query('//*[@id="statistics"]')->item(0)->textContent);
            $this->assertCount(3, $dom->query('//*[@class="service-card"]'));
            $this->assertCount(3, $dom->query('//*[@class="stat-item"]'));
            foreach (['hero-overlay', 'hero-content', 'service-icon', 'service-title', 'service-desc', 'section-divider', 'fade-up', 'footer-about'] as $class) {
                $response->assertSee($class);
            }
            $response->assertSee('--primary:       #63C1E7', false)->assertSee('--accent:        #F27C31', false)->assertSee('--navy:          #0d2b45', false);
            $response->assertSee('photo-1488521787991-ed7bbaae773c')->assertSee('photo-1542810634-71277d95dcbb')->assertSee('photo-1509099836639-18ba1795216d');
            $response->assertSee("window.location.assign('/' + lang)", false)->assertSee('bootstrap.rtl.min.css');
        }
    }

    public function test_fictional_claims_controls_and_placeholder_links_are_removed(): void
    {
        $response = $this->get('/en')->assertOk();
        foreach (['Our Specialised Services', 'Zakāt Calculation', 'Adahi', 'Gift Donations', 'Monthly Sponsorship', 'Emergency Relief Parcels', 'Corporate Partnerships', '18,500', 'Countries Served', 'Direct Beneficiaries', 'Completed Projects', '#partners', 'partner-logo', 'scrollPartners', 'Mercy Foundation', 'Goodness Fund', 'Dev Bank', 'Crescent Authority', 'Namaa Foundation', 'Ihsan League', 'Giving Society', 'Hope Centre', 'newsletter', 'social-btn', 'fa-brands', 'fa-phone', 'fa-envelope', 'WhatsApp', 'Messenger', 'info@alkalimah.org', '+966', 'Khartoum', 'Africa and beyond', 'Thousands of Lives', 'graduation project', 'href="#"'] as $removed) {
            $response->assertDontSee($removed, false);
        }
        $dom = $this->dom($response->getContent());
        $this->assertCount(0, $dom->query('//footer//input | //footer//button | //*[@id="partners"]'));
        $this->assertStringNotContainsString('340', $dom->query('//*[@id="statistics"]')->item(0)->textContent);
        $this->assertStringNotContainsString('12', $dom->query('//*[@id="statistics"]')->item(0)->textContent);
    }

    public function test_footer_and_public_navigation_have_real_localized_destinations(): void
    {
        foreach (['en', 'ar'] as $locale) {
            $dom = $this->dom($this->get('/'.$locale)->assertOk()->getContent());
            $allowed = [route('home.localized', ['locale' => $locale]), route('cases.index', ['locale' => $locale]), route('login'), route('register'), '#services', '#impactAreas'];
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

    public function test_categories_are_bounded_active_localized_escaped_and_link_to_valid_filters(): void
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
            $this->assertCount(6, $categories);
            $dom = $this->dom($response->getContent());
            $links = $dom->query('//*[@id="impactAreas"]//a');
            $this->assertCount(6, $links);
            foreach ($categories as $category) {
                $this->assertSame(['slug', 'name_'.$locale], array_keys($category->getAttributes()));
            }
            foreach ($links as $link) {
                parse_str(parse_url($link->getAttribute('href'), PHP_URL_QUERY), $query);
                $category = Category::where('slug', $query['category'])->sole();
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
