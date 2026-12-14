<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerbaruiBrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:150',
                Rule::unique('brands', 'name')
                    ->ignore($this->route('brand')),
            ],

            'description' => ['sometimes', 'nullable', 'string'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
