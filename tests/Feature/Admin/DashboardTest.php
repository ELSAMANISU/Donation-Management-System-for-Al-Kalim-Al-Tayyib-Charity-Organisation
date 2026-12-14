<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_normal_user_is_forbidden_from_accessing_administration_dashboard_directly(): void
    {
        $this->actingAs(User::factory()->user()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_access_administration_dashboard(): void
    {
        app()->setLocale('en');
        $admin = User::factory()->admin()->create(['name' => 'Dashboard Admin']);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('data-admin-label="overview">Overview</span>', false)
            ->assertSee('data-admin-label="admin">Administrator</span>', false)
            ->assertSee(route('home.localized', ['locale' => 'en']))
            ->assertSee(route('admin.help-applications.index'))
            ->assertSee(route('admin.help-applications.in-review.index'))
            ->assertSee(route('admin.help-applications.decided.index'))
            ->assertSee(route('admin.categories.index'))
            ->assertSee(route('admin.campaigns.index'))
            ->assertSee(route('admin.users.index'))
            ->assertSee(route('admin.reports.index'))
            ->assertSee(route('profile.edit'))
            ->assertSee('method="POST" action="'.route('logout').'"', false)
            ->assertSee('Dashboard Admin')
            ->assertDontSee('data-admin-label="administrators"', false);

        $this->get(route('admin.administrators.index'))->assertForbidden();
    }

    public function test_super_admin_can_access_administration_dashboard(): void
    {
        app()->setLocale('en');
        $superAdmin = User::factory()->superAdmin()->create(['name' => 'Dashboard Super Admin']);

        $this->actingAs($superAdmin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Super Admin')
            ->assertSee('data-admin-label="super_admin">Super administrator</span>', false)
            ->assertSee(route('admin.administrators.index'));
    }

    public function test_arabic_admin_shell_localizes_navigation_and_preserves_existing_page_content(): void
    {
        app()->setLocale('ar');
        $this->actingAs(User::factory()->admin()->create());

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('<html lang="ar" dir="rtl"', false)
            ->assertSee('data-admin-label="overview">نظرة عامة</span>', false)
            ->assertSee('data-admin-label="quick_actions">إجراءات سريعة</span>', false)
            ->assertDontSee('data-admin-label="overview">Overview</span>', false);

        $response = $this->get(route('admin.help-applications.in-review.index'))
            ->assertOk()
            ->assertSee('admin-parent-current')
            ->assertSeeInOrder(['aria-current="page"', 'data-admin-label="review">قيد المراجعة</span>'], false)
            ->assertSee('Help Applications Under Review');
        $this->assertMatchesRegularExpression('/<details class="admin-nav-group"\s+open\s*>/', $response->getContent());
    }

    public function test_disabled_authenticated_administrator_is_logged_out_and_redirected_to_login(): void
    {
        $admin = User::factory()->admin()->create();
        $admin->forceFill(['is_active' => false])->save();

        $response = $this->actingAs($admin)->get('/admin');

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => trans('auth.failed'),
        ]);
    }

    public function test_dashboard_displays_database_backed_counts_without_exposing_other_user_data(): void
    {
        app()->setLocale('en');
        $admin = User::factory()->admin()->create(['name' => 'Count Administrator']);
        User::factory()->user()->create(['email' => 'private-user@example.com']);
        User::factory()->user()->disabled()->create();
        User::factory()->superAdmin()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertViewHas('counts', [
                'total_users' => 4,
                'active_users' => 3,
                'disabled_users' => 1,
                'administrator_accounts' => 2,
            ])
            ->assertSee('Total users')
            ->assertSee('Active users')
            ->assertSee('Disabled users')
            ->assertSee('Administrator accounts')
            ->assertDontSee('private-user@example.com');
    }

    public function test_authenticated_navigation_shows_admin_link_only_to_administrators(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->user()->create();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Administration Dashboard')
            ->assertDontSee('لوحة الإدارة')
            ->assertDontSee('data-admin-shell', false);

        app()->setLocale('ar');
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('لوحة الإدارة')
            ->assertDontSee('Administration Dashboard')
            ->assertDontSee('data-admin-shell', false);
        app()->setLocale('en');

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('Administration Dashboard');
    }
}
