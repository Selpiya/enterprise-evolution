<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanCreatorCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $campaign = $this->route('campaign');

        return [
            'creator_id' => [
                'required',
                'string',

                Rule::exists('creators', 'creator_id')
                    ->where('status', 'active'),

                Rule::unique('creator_campaigns', 'creator_id')
                    ->where('campaign_id', $campaign->campaign_id),
            ],
        ];
    }
}
