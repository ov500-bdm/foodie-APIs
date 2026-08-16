<?php

namespace App\Http\Requests;

use App\Http\Helpers\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('dish_id') && ! $this->has('dishId')) {
            $this->merge(['dishId' => $this->input('dish_id')]);
        }
    }

    public function rules(): array
    {
        return [
            'dishId'                  => ['required', 'integer', 'exists:dishes,id'],
            'quantity'                => ['sometimes', 'integer', 'min:1', 'max:50'],
            'clearCart'               => ['sometimes', 'boolean'],
            'customizations'          => ['sometimes', 'array'],
            'customizations.*.groupId'  => ['required_with:customizations', 'string'],
            'customizations.*.optionId' => ['required_with:customizations', 'integer'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            ApiResponse::validationError($validator->errors()->toArray()),
        );
    }
}
