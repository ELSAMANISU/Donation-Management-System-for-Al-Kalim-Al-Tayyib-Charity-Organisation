<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function login(string $locale): RedirectResponse
    {
        session(['review_locale' => $locale]);

        return redirect()->route('login')->with('status', __('reviews.login', [], $locale));
    }

    public function save(ReviewRequest $request, string $locale, ?Review $review = null): RedirectResponse
    {
        $review ??= new Review;
        $review->user_id = $request->user()->id;
        $review->rating = $request->integer('rating');
        $review->comment = $request->validated('comment');
        $review->display_name = $request->validated('display_name');
        $review->status = 'pending';
        $review->reviewed_at = $review->reviewed_by = null;

        $url = route('home.localized', $locale).'#reviews';
        try {
            if ($review->exists) {
                // Always reset moderation, including when approval raced this edit.
                $updated = Review::whereKey($review->id)->where('user_id', $request->user()->id)->update([
                    ...$review->only(['rating', 'comment', 'display_name', 'status', 'reviewed_at', 'reviewed_by']),
                    'revision' => DB::raw('revision + 1'),
                ]);
                abort_unless($updated, 404);
            } else {
                $review->save();
            }
        } catch (UniqueConstraintViolationException) {
            return redirect($url)->with('review_notice', 'duplicate');
        }

        return redirect($url)->with('review_notice', 'thanks');
    }

    public function destroy(string $locale, Review $review): RedirectResponse
    {
        Gate::authorize('delete', $review);
        $review->delete();

        return redirect(route('home.localized', $locale).'#reviews')->with('review_notice', 'deleted');
    }
}
