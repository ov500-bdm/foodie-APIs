<?php

namespace App\Http\Requests\Admin;

use App\Http\Helpers\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreAdminRestaurantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:255'],
            'address'       => ['required', 'string'],
            'city'          => ['required', 'string', 'max:100'],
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
