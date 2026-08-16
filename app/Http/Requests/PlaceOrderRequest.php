<?php

namespace App\Http\Requests;

use App\Http\Helpers\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class PlaceOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'addressId'            => ['required', 'integer'],
            'contactNumber'        => ['required', 'string', 'regex:/^[0-9]{10}$/'],
            'deliveryInstructions' => ['nullable', 'string', 'max:500'],
            'paymentMethod'        => ['required', 'string', 'in:cod,upi,card'],
            'couponCode'           => ['nullable', 'string', 'max:50'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            ApiResponse::validationError($validator->errors()->toArray()),
        );
    }
}
