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

    // Inbox that receives quote requests from the contact page
    'quotes' => [
        'to' => env('QUOTE_REQUEST_TO', 'info@nexaminingservices.com'),
        // Optional comma-separated copies, e.g. a tester's inbox. Empty on the live site.
        'cc' => array_values(array_filter(array_map('trim', explode(',', (string) env('QUOTE_REQUEST_CC', ''))))),
        // Hidden copies (comma-separated). Blind, so they never show up when sales reply-all to the
        // buyer. Set only in the live server's .env: addresses stay out of the public repo.
        'bcc' => array_values(array_filter(array_map('trim', explode(',', (string) env('QUOTE_REQUEST_BCC', ''))))),
    ],

    // Nexa's contact number, used for WhatsApp links and as the phone number in structured data.
    // Digits only, with country code: 27718705016 is +27 71 870 5016. Set here rather than in .env:
    // it is public and the same everywhere, and deploys never update the server's .env.
    'whatsapp' => [
        'number' => '27718705016',
    ],

    // Footer social links; leave blank to hide the icon
    'social' => [
        'linkedin' => env('LINKEDIN_URL'),
        'facebook' => env('FACEBOOK_URL'),
    ],

];
