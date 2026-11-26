<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PublicHomepageBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['cursor' => ['required', 'string', 'max:4096']];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (array_keys($this->query()) !== ['cursor'] || $this->getContent() !== '') {
                $validator->errors()->add('cursor', 'Invalid cursor.');
            }
        });
    }

    protected function failedValidation(ValidatorContract $validator): void
    {
        // Never redirect or flash an opaque token; the batch exception response is generic.
        abort(422);
    }
}
