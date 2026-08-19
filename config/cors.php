<?php

return [
    'paths' => ['api/*', 'storage/*', 'files/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => ['http://localhost:59934', 'http://127.0.0.1:59934'],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
