<?php

namespace App\Http\Requests;

use App\Http\Helpers\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type'      => ['sometimes', 'string', 'max:50'],
            'address'   => ['sometimes', 'string'],
            'city'      => ['sometimes', 'string', 'max:255'],
            'pincode'   => ['sometimes', 'string', 'max:10'],
            'landmark'  => ['nullable', 'string', 'max:255'],
            'isDefault' => ['sometimes', 'boolean'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            ApiResponse::validationError($validator->errors()->toArray()),
        );
    }
}
