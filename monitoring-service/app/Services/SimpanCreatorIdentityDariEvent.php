<?php

namespace App\Services;

use App\Models\CreatorIdentityMapping;
use Illuminate\Support\Str;
use InvalidArgumentException;

class SimpanCreatorIdentityDariEvent
{
    public function handle(array $data): CreatorIdentityMapping
    {
        $keycloakSub = $data['keycloak_sub'] ?? null;
        $creatorId = $data['creator_id'] ?? null;

        if (
            !is_string($keycloakSub) ||
            !Str::isUuid($keycloakSub) ||
            !is_string($creatorId) ||
            trim($creatorId) === ''
        ) {
            throw new InvalidArgumentException(
                'Payload identity Creator tidak valid.'
            );
        }

        $byCreator = CreatorIdentityMapping::query()
            ->where('creator_id', $creatorId)
            ->first();

        $bySub = CreatorIdentityMapping::query()
            ->where('keycloak_sub', $keycloakSub)
            ->first();

        if (
            ($byCreator && $byCreator->keycloak_sub !== $keycloakSub) ||
            ($bySub && $bySub->creator_id !== $creatorId)
        ) {
            throw new InvalidArgumentException(
                'Identity Creator sudah terhubung dengan identitas lain.'
            );
        }

        return $byCreator ?? $bySub ?? CreatorIdentityMapping::create([
            'keycloak_sub' => $keycloakSub,
            'creator_id' => $creatorId,
        ]);
    }
}
