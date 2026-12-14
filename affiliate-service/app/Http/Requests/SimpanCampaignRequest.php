<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand_id' => [
                'required',
                'integer',
                Rule::exists('brands', 'id')
                    ->where('is_active', true),
            ],

            'name' => [
                'required',
                'string',
                'max:200',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'destination_url' => [
                'required',
                'string',
                'url',
                'max:2048',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],

            'status' => [
		    'sometimes',
		    'required',
		    'string',
		    Rule::in([
		        'draft',
		        'active',
		        'paused',
		        'completed',
		    ]),
		],

            'product_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'product_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('products', 'id')
                    ->where('brand_id', $this->input('brand_id'))
                    ->where('is_active', true),
            ],
        ];
    }
}
