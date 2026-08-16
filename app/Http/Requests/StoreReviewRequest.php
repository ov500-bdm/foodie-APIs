<?php

namespace App\Http\Requests;

use App\Http\Helpers\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'orderId' => ['nullable', 'string'],
            'rating'  => ['required', 'integer', 'min:1', 'max:5'],
            'text'    => ['nullable', 'string', 'max:1000'],
            'photos'  => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'max:5120'],  // 5MB max per photo
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            ApiResponse::validationError($validator->errors()->toArray()),
        );
    }
}
