<?php

namespace App\Http\Requests\Admin;

use App\Http\Helpers\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateAdminRestaurantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => ['sometimes', 'string', 'max:255'],
            'address'       => ['sometimes', 'string'],
            'city'          => ['sometimes', 'string', 'max:100'],
            'cuisine'       => ['nullable', 'string', 'max:255'],
            'image_url'     => ['nullable', 'url'],
            'delivery_fee'  => ['nullable', 'integer', 'min:0'],
            'delivery_time' => ['nullable', 'string', 'max:50'],
            'is_open'       => ['sometimes', 'boolean'],
            'is_featured'   => ['sometimes', 'boolean'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            ApiResponse::validationError($validator->errors()->toArray()),
        );
    }
}
