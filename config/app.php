<?php
use App\Support\Env;

return [
    'app' => [
        'name' => Env::get('APP_NAME', 'Clinic App'),
        'env' => Env::get('APP_ENV', 'prod'),
        'debug' => Env::bool('APP_DEBUG', false),
        'hotline' => Env::get('CLINIC_HOTLINE', '000-000'),
        'max_limit' => Env::int('MAX_APPOINTMENTS_PER_REQUEST', 1),
    ],
];