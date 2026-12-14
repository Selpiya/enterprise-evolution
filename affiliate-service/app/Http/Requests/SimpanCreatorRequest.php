<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanCreatorRequest extends FormRequest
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
                'unique:creators,creator_id',
                Rule::unique(
                    'creator_identity_mappings',
                    'creator_id'
                ),
            ],

            'keycloak_sub' => [
                'required',
                'uuid',
                Rule::unique(
                    'creator_identity_mappings',
                    'keycloak_sub'
                ),
            ],

            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'email' => [
                'required',
                'email',
                'max:150',
                'unique:creators,email',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'status' => [
                'sometimes',
                Rule::in([
                    'active',
                    'inactive',
                    'suspended',
                ]),
            ],
        ];
    }
}
