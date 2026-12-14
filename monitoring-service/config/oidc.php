<?php

return [
    'issuer' => env(
        'OIDC_ISSUER',
        'http://localhost:8080/realms/bintang-agency'
    ),

    'jwks_url' => env(
        'OIDC_JWKS_URL',
        'http://host.docker.internal:8080/realms/bintang-agency/protocol/openid-connect/certs'
    ),

    'audience' => env('OIDC_AUDIENCE', 'monitoring-api'),

    'leeway' => (int) env('OIDC_LEEWAY', 30),

    'batas_per_menit' => (int) env('OIDC_BATAS_PER_MENIT', 60),
];