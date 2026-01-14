<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // ORIGENS QUE PODEM ACESSAR A API
    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Se for usar cookies / Sanctum entre domínios, mude para true
    'supports_credentials' => false,
];