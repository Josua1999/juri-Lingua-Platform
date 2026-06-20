<?php

/**
 * Juri Lingua — Platform Configuration
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Company Information
    |--------------------------------------------------------------------------
    */

    'company' => [
        'name'    => env('JL_COMPANY_NAME', 'Juri Lingua'),
        'tagline' => 'Professional Academic Editing Services',
        'email'   => env('JL_COMPANY_EMAIL', 'info@jurilingua.com'),
        'phone'   => env('JL_COMPANY_PHONE', '+6281234567890'),
        'address' => env('JL_COMPANY_ADDRESS', 'Indonesia'),
        'website' => env('JL_COMPANY_WEBSITE', 'https://jurilingua.com'),
    ],

    /*
    |--------------------------------------------------------------------------
    | WhatsApp API Configuration
    |--------------------------------------------------------------------------
    */

    'whatsapp' => [
        'enabled'  => env('WHATSAPP_ENABLED', false),
        'provider' => env('WHATSAPP_PROVIDER', 'fonnte'), // fonnte, wablas
        'api_url'  => env('WHATSAPP_API_URL', 'https://api.fonnte.com/send'),
        'api_key'  => env('WHATSAPP_API_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Gateway (Midtrans)
    |--------------------------------------------------------------------------
    */

    'payment' => [
        'provider'    => env('PAYMENT_PROVIDER', 'midtrans'),
        'server_key'  => env('MIDTRANS_SERVER_KEY'),
        'client_key'  => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
        'snap_url'    => env('MIDTRANS_SNAP_URL', 'https://app.sandbox.midtrans.com/snap/snap.js'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Document Vault
    |--------------------------------------------------------------------------
    */

    'vault' => [
        'disk'       => env('VAULT_DISK', 'vault'),
        'cipher'     => 'aes-256-cbc',
        'max_file_size' => 20 * 1024 * 1024, // 20 MB
        'allowed_mimes' => [
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document', // .docx
        ],
        'allowed_extensions' => ['docx'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Quotation Settings
    |--------------------------------------------------------------------------
    */

    'quotation' => [
        'validity_days' => 30, // Quotation valid for 30 days
        'stamp_image'   => env('JL_STAMP_IMAGE', null), // Path to digital stamp image
    ],

    /*
    |--------------------------------------------------------------------------
    | Timezone
    |--------------------------------------------------------------------------
    */

    'timezone' => 'Asia/Makassar', // WITA (UTC+8)

];
