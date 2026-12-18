<?php

namespace App\Http\Requests;

use App\Models\Review;
use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    protected $errorBag = 'review';

    public function authorize(): bool
    {
        $review = $this->route('review');

        return $review ? $this->user()->can('update', $review) : $this->user()->can('create', Review::class);
    }

    protected function getRedirectUrl(): string
    {
        return route('home.localized', $this->route('locale')).'#reviews';
    }

    public function rules(): array
    {
        return ['rating' => ['required', 'integer', 'between:1,5', 'regex:/^[1-5]$/'],
            'comment' => ['required', 'string', 'between:10,500', 'not_regex:/@|(?:\pN[\s().+-]*){7}/u'],
            'display_name' => ['required', 'string', 'max:60', 'regex:/^[\pL\pM]+(?:[ \x27-][\pL\pM]+)*$/u']];
    }

    public function messages(): array
    {
        $t = __('reviews', [], $this->route('locale'));

        return ['rating' => $t['badRating'], 'comment' => $t['badComment'], 'display_name' => $t['badName']];
    }
}
