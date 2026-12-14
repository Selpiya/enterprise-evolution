<?php

namespace App\Http\Requests;

use App\Models\Campaign;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerbaruiCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $campaign = $this->route('campaign');

        $brandId = $campaign instanceof Campaign
            ? $campaign->brand_id
            : null;

        return [
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:200',
            ],

            'description' => [
                'sometimes',
                'nullable',
                'string',
            ],

            'destination_url' => [
                'sometimes',
                'required',
                'string',
                'url',
                'max:2048',
            ],

            'start_date' => [
                'sometimes',
                'required',
                'date',
            ],

            'end_date' => [
                'sometimes',
                'required',
                'date',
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
                'sometimes',
                'required',
                'array',
                'min:1',
            ],

            'product_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('products', 'id')
                    ->where('brand_id', $brandId)
                    ->where('is_active', true),
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $campaign = $this->route('campaign');

            if (! $campaign instanceof Campaign) {
                return;
            }

            $startDate = $this->input(
                'start_date',
                $campaign->start_date?->toDateString()
            );

            $endDate = $this->input(
                'end_date',
                $campaign->end_date?->toDateString()
            );

            if (
                $startDate &&
                $endDate &&
                strtotime($startDate) !== false &&
                strtotime($endDate) !== false &&
                strtotime($endDate) < strtotime($startDate)
            ) {
                $validator->errors()->add(
                    'end_date',
                    'Tanggal selesai tidak boleh sebelum tanggal mulai.'
                );
            }
        });
    }
}
