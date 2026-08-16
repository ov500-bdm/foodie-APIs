<?php

namespace App\Http\Requests\Admin;

use App\Http\Helpers\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreAdminCouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code'            => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'discount_amount' => ['required', 'integer', 'min:1'],
            'min_order'       => ['required', 'integer', 'min:0'],
            'max_discount'    => ['nullable', 'integer', 'min:1'],
            'expires_at'      => ['nullable', 'date'],
            'is_active'       => ['sometimes', 'boolean'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            ApiResponse::validationError($validator->errors()->toArray()),
        );
    }
}
