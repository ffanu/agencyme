<?php

return [
    // Enable extra protections and convenience routes for public live previews.
    'enabled' => (bool) env('DEMO_MODE', false),

    // One-click demo login routes (/demo-login/{type}).
    'auto_login' => (bool) env('DEMO_AUTO_LOGIN', true),

    'accounts' => [
        'admin' => env('DEMO_ADMIN_EMAIL', 'admin@demo.test'),
        'staff' => env('DEMO_STAFF_EMAIL', 'staff@demo.test'),
        'client' => env('DEMO_CLIENT_EMAIL', 'client@demo.test'),
        'limited' => env('DEMO_LIMITED_EMAIL', 'limited@demo.test'),
    ],

    // Safety rails (recommended for public demos).
    'block_delete' => (bool) env('DEMO_BLOCK_DELETE', true),
    'block_uploads' => (bool) env('DEMO_BLOCK_UPLOADS', true),
];

