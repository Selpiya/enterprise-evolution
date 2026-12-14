<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class CreatorIdentityTerdaftar
{
    use Dispatchable;

    public function __construct(
        public string $keycloakSub,
        public string $creatorId
    ) {
    }

    public function payload(): array
    {
        return [
            'keycloak_sub' => $this->keycloakSub,
            'creator_id' => $this->creatorId,
        ];
    }
}
