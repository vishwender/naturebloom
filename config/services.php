<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'razorpay' => [
        'key_id' => env('RAZORPAY_KEY_ID'),
        'key_secret' => env('RAZORPAY_KEY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
    ],

    'whatsapp' => [
        'enquiry_number' => env('WHATSAPP_NUMBER', '918091033809'),
        'catalog' => env('WHATSAPP_CATALOG_URL'),
    ],

    'quote_only' => true,

    'delivery_zones' => [
        'near' => ['label' => 'Within 5 km', 'charge' => 400],
        'outer' => ['label' => 'Over 5 km and up to 12 km', 'charge' => 1000],
    ],

    'nursery' => [
        'announcement' => 'Locally grown plants',
        'headline' => 'Bring Nature Home',
        'address' => 'Vill. Masrerh P.O. Mandal Teh. Dharamshala, Kangra, Himachal Pradesh 176001',
        'hours' => '9:00 AM – 7:00 PM',
        'email' => env('NURSERY_EMAIL'),
        'delivery' => 'Local delivery in Dharamshala',
        'instagram' => 'https://www.instagram.com/nature_bloom_flower_nursery/',
        'facebook' => 'https://www.facebook.com/profile.php?id=100064027390836',
        'youtube' => 'https://www.youtube.com/@naturebloom-fr1zf',
        'hero' => '/bloom.webp',
        'seasonal' => '/bloom.webp',
        'indoor' => '/indoor.webp',
        'gallery' => [],
    ],

];
