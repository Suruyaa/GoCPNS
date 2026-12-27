<?php

return [
    'source_dir' => env('CPNS_SOURCE_DIR') ?: storage_path('cpns-source'),

    'guest_cookie' => [
        'name' => 'gocpns_guest',
        'length' => 64,
        'ttl_minutes' => 60 * 24 * 365,
    ],

    'passing_grade' => [
        'twk' => 65,
        'tiu' => 80,
        'tkp' => 166,
    ],

    'tryout' => [
        'duration_minutes' => 100,
        'grace_seconds' => 15,
        'composition' => [
            'twk' => 30,
            'tiu' => 35,
            'tkp' => 45,
        ],
    ],

    'gamification' => [
        'timezone' => 'Asia/Jakarta',
        'base_xp_per_correct' => 15,
        'stage_star_bonus' => [
            1 => 30,
            2 => 60,
            3 => 100,
        ],
        'tryout_completion_xp' => 150,
        'tryout_pass_bonus_xp' => 200,
    ],

    'allowed_library_mimes' => [
        'application/pdf',
        'audio/mpeg',
        'video/mp4',
        'video/x-matroska',
        'video/webm',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-excel',
        'image/jpeg',
        'image/png',
        'image/webp',
        'text/plain',
        'text/rtf',
        'application/rtf',
        'application/zip',
        'application/vnd.rar',
        'application/x-rar-compressed',
    ],
];
