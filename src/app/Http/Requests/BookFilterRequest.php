<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookFilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category' => [
                'sometimes',
                'string',
                'max:255'
            ],

            'min_price' => [
                'sometimes',
                'numeric',
                'min:0'
            ],

            'max_price' => [
                'sometimes',
                'numeric',
                'min:0',
                ...($this->filled('min_price')
                    ? ['gte:min_price']
                    : []),
            ],

            'min_rating' => [
                'sometimes',
                'integer',
                'between:1,5'
            ],

            'per_page' => [
                'sometimes',
                'integer',
                'between:1,100'
            ],

            'page' => [
                'sometimes',
                'integer',
                'min:1'
            ],
        ];
    }
}
