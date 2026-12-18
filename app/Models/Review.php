<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    const STATUSES = ['pending', 'approved', 'rejected', 'hidden'];

    public function actions(): array
    {
        return match ($this->status) {
            'pending' => ['approved', 'rejected'],
            'approved' => ['hidden', 'rejected'],
            'hidden' => ['approved', 'rejected'],
            'rejected' => ['approved']
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function publicName(User $user): string
    {
        // Never infer a public identity from an email, number or arbitrary account string.
        return preg_match('/^[\pL\pM]+(?:[ \x27-][\pL\pM]+)*$/u', trim($user->name))
        ? mb_substr(trim($user->name), 0, 60) : '';
    }

    public static function published(string $locale): array
    {
        $rows = self::where('status', 'approved')->whereIn('user_id', User::select('id')->where('is_active', true))
            ->latest('reviewed_at')->get(['display_name', 'rating', 'comment'])->toArray();
        if (app()->environment('local')) {
            $examples = require resource_path('reviews/demo.php');
            foreach ($examples as $i => [$rating,$en,$ar,$english,$arabic]) {
                $rows[] = ['rating' => $rating, 'display_name' => $locale === 'ar' ? $ar : $en, 'comment' => $locale === 'ar' ? $arabic : $english, 'photo' => 'images/testimonials/'.($i + 1).'.webp'];
            }
        }

        return $rows;
    }
}
