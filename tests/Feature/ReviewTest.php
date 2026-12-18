<?php

namespace Tests\Feature;

use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private array $fields = ['display_name' => 'Sam Ali', 'rating' => 4, 'comment' => 'Easy to browse <script>example</script>'];

    public function test_examples_are_local_only_unique_and_bilingual(): void
    {
        $this->assertEmpty(Review::published('en'));
        $this->app['env'] = 'local';
        foreach (['ar', 'en'] as $lang) {
            $list = Review::published($lang);
            $this->assertSame($list, Review::published($lang));
            $this->assertCount(10, array_unique(array_column($list, 'comment')));
            $this->assertCount(10, array_unique(array_column($list, 'display_name')));
            $this->assertSame([5, 5, 4, 5, 5, 5, 4, 5, 5, 5], array_column($list, 'rating'));
            $hashes = [];
            foreach ($list as $item) {
                $file = public_path($item['photo']);
                $this->assertSame([448, 448, IMAGETYPE_WEBP], array_slice(getimagesize($file), 0, 3));
                $hashes[] = hash_file('sha256', $file);
            }
            $this->assertCount(10, array_unique($hashes));
            $this->get('/'.$lang)->assertOk()->assertSeeTextInOrder([__('reviews.write', [], $lang), __('reviews.demo', [], $lang)])->assertSee($list[0]['comment']);
        }
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_login_validation_and_ownership(): void
    {
        $this->post('/en/reviews', $this->fields)->assertRedirect();
        $this->get('/ar/reviews/login')->assertRedirect(route('login'))->assertSessionHas('status', __('reviews.login', [], 'ar'));
        $owner = User::factory()->create();
        $this->post('/login', ['email' => $owner->email, 'password' => 'password'])->assertRedirect(route('home.localized', 'ar').'#reviews');
        $this->post('/ar/reviews', ['rating' => 6, 'comment' => 'short', 'display_name' => 'x@example.com'])->assertSessionHasErrors(['rating', 'comment', 'display_name'], null, 'review');
        $this->post('/en/reviews', ['rating' => 1.5, 'comment' => str_repeat('a', 501)] + $this->fields)->assertSessionHasErrors(['rating', 'comment'], null, 'review');
        $other = User::factory()->create();
        $this->post('/en/reviews', $this->fields + ['status' => 'approved', 'user_id' => $other->id])->assertSessionHas('review_notice', 'thanks');
        $row = Review::sole();
        $this->assertSame($owner->id, $row->user_id);
        $this->assertSame('pending', $row->status);
        $this->post('/en/reviews', $this->fields)->assertSessionHas('review_notice', 'duplicate');
        $this->assertDatabaseCount('reviews', 1);
        $this->actingAs($other)->get('/en')->assertDontSee($row->comment);
        $this->put('/en/reviews/'.$row->id, $this->fields)->assertForbidden();
        $this->delete('/en/reviews/'.$row->id)->assertForbidden();
        $this->get('/admin/reviews')->assertForbidden();
        $this->post('/admin/reviews/'.$row->id, ['action' => 'approved', 'revision' => 1])->assertForbidden();
        $this->actingAs($owner)->delete('/en/reviews/'.$row->id)->assertRedirect();
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_disabled_and_deleted_accounts_do_not_publish_reviews(): void
    {
        $owner = User::factory()->create();
        $this->actingAs($owner)->post('/en/reviews', $this->fields)->assertRedirect();
        $row = Review::sole();
        $this->actingAs(User::factory()->admin()->create())->post('/admin/reviews/'.$row->id, ['action' => 'approved', 'revision' => 1])->assertRedirect();
        $this->assertCount(1, Review::published('en'));
        $owner->is_active = false;
        $owner->save();
        $this->assertEmpty(Review::published('en'));
        $owner->delete();
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_moderation_edit_privacy_and_audit(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $this->actingAs($owner)->post('/en/reviews', $this->fields)->assertRedirect();
        $row = Review::sole();
        $path = '/admin/reviews/'.$row->id;
        $this->actingAs($admin)->get('/admin/reviews?rating=4&name=Sam&status=pending')->assertOk()->assertSee($row->comment);
        $this->get('/admin/reviews?rating=2')->assertDontSee($row->comment);
        $this->post($path, ['action' => 'pending', 'revision' => 1])->assertSessionHasErrors('action');
        foreach (['rejected', 'approved', 'hidden', 'approved'] as $i => $state) {
            $this->post($path, ['action' => $state, 'revision' => $i + 1, 'comment' => 'Overwritten'])->assertRedirect();
            $this->assertSame($state, $row->refresh()->status);
            $this->assertSame($this->fields['comment'], $row->comment);
            $page = $this->get('/ar')->assertOk()->assertDontSee($owner->email);
            if ($state === 'approved') {
                $page->assertSee($row->comment)->assertDontSee($row->comment, false);
            } else {
                $page->assertDontSee($row->comment);
            }
        }
        $this->assertDatabaseHas('audit_logs', ['action' => 'review.hidden']);
        $this->actingAs($owner)->put('/ar/reviews/'.$row->id, ['comment' => '  تجربتي في تصفح الموقع  ', 'rating' => 5] + $this->fields)->assertRedirect();
        $this->assertSame('pending', $row->refresh()->status);
        $this->assertSame('تجربتي في تصفح الموقع', $row->comment);
        $this->assertNull($row->reviewed_by);
        $this->actingAs(User::factory()->superAdmin()->create())->post($path, ['action' => 'approved', 'revision' => 5])->assertStatus(409);
        $this->get('/en')->assertDontSee($row->comment);
        $this->post($path, ['action' => 'delete', 'revision' => 6])->assertRedirect();
        $this->assertDatabaseCount('reviews', 0);
    }
}
