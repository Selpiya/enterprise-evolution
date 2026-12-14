<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class SimpanAffiliateLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'creator_id' => [
                'required',
                'string',
                'max:100',
                Rule::exists('creators', 'creator_id')
                    ->where('status', 'active'),
            ],

            'campaign_id' => [
		    'required',
		    'string',
		    'max:100',
		    Rule::exists('campaigns', 'campaign_id')
		        ->where('status', 'active'),
		],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {

            if (
                $validator->errors()->has('creator_id') ||
                $validator->errors()->has('campaign_id')
            ) {
                return;
            }

            $creatorId = $this->input('creator_id');
            $campaignId = $this->input('campaign_id');

            // Memastikan Creator sudah terdaftar
            // pada Campaign yang dipilih.
            $terdaftar = DB::table('creator_campaigns')
                ->where('creator_id', $creatorId)
                ->where('campaign_id', $campaignId)
                ->where('status', 'active')
                ->exists();

            if (! $terdaftar) {
                $validator->errors()->add(
                    'creator_id',
                    'Creator belum terdaftar secara aktif pada Campaign ini.'
                );
            }

            // Memastikan Campaign memiliki Destination URL.
            $destinationUrl = DB::table('campaigns')
                ->where('campaign_id', $campaignId)
                ->value('destination_url');

            if (blank($destinationUrl)) {
                $validator->errors()->add(
                    'campaign_id',
                    'Campaign belum memiliki Destination URL.'
                );
            }
        });
    }
}
