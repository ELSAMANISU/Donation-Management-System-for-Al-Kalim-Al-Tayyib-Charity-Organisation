<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        app()->setLocale('en');
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk()
            ->assertSee('Al-Kalim Al-Tayyib Donation Platform')
            ->assertSee('<html lang="en" dir="ltr">', false);
        $this->assertActiveSection($response, 'personal');
    }

    public function test_profile_displays_arabic_labels_and_initials_in_rtl(): void
    {
        app()->setLocale('ar');
        $user = User::factory()->create(['name' => 'محمد أحمد']);

        $response = $this->actingAs($user)->get('/profile');

        $response->assertOk()
            ->assertSee('<html lang="ar" dir="rtl">', false)
            ->assertSee('جمعية الكلم الطيب الخيرية')
            ->assertSee('البيانات الشخصية')
            ->assertSee('مأ');
        $this->assertActiveSection($response, 'personal');
    }

    public function test_profile_requires_authentication(): void
    {
        $this->get('/profile')->assertRedirect(route('login'));
    }

    public function test_shared_navigation_keeps_the_profile_link_on_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee(route('profile.edit'))
            ->assertSeeText('My Account')
            ->assertSee('css/profile.css')
            ->assertSee('css/account-services.css');
    }

    public function test_invalid_profile_information_reopens_personal_information(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->from('/profile')
            ->followingRedirects()
            ->patch('/profile', ['name' => '', 'email' => 'invalid']);

        $response->assertOk()->assertSee('aria-invalid="true" aria-describedby="profile-email-errors"', false);
        $this->assertActiveSection($response, 'personal');
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);

        $page = $this->get('/profile')->assertSee(__('account_profile.profile_saved'));
        $this->assertActiveSection($page, 'personal');
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());

        $page = $this->get('/profile')
            ->assertSee('aria-invalid="true" aria-describedby="profile-deletion-errors"', false)
            ->assertSee('style="display: block;"', false);
        $this->assertActiveSection($page, 'management');
    }

    private function assertActiveSection(TestResponse $response, string $active): void
    {
        foreach (['personal', 'security', 'management'] as $section) {
            $pressed = $section === $active ? 'true' : 'false';
            $response->assertSee('aria-controls="profile-'.$section.'" aria-pressed="'.$pressed.'"', false);
        }
    }
}
