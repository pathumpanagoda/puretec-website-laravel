<?php

return [
    'site_name' => env('APP_NAME', 'Puretec'),
    'site_url' => env('APP_URL', 'https://puretec.lk'),
    'site_description' => 'Puretec delivers cutting-edge custom software development, web applications, and IT solutions in Sri Lanka.',

    'admin' => [
        'username' => env('ADMIN_USERNAME', 'admin'),
        'password' => env('ADMIN_PASSWORD', 'puretec2024'),
    ],

    'contact' => [
        'email' => env('PURETEC_CONTACT_EMAIL', 'pureteclk@gmail.com'),
        'phone' => env('PURETEC_CONTACT_PHONE', '+94769254290'),
        'whatsapp' => env('PURETEC_WHATSAPP_NUMBER', '94769254290'),
    ],

    'uploads' => [
        'max_size_kb' => 10240, // 10MB
        'app_max_size_kb' => (int) env('PURETEC_APP_MAX_SIZE_KB', 102400), // 100MB
        'allowed_mimes' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'],
    ],
];
