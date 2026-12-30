<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SBI NextGen UAT Configuration
    |--------------------------------------------------------------------------
    */

    'source_id' => env('SBI_SOURCE_ID'),
    'corporate_code' => env('SBI_CORPORATE_CODE'),
    'corporate_product_code' => env('SBI_CORPORATE_PRODUCT_CODE'),
    
    
    
    
    'api_url' => env('SBI_API_URL'),

    'posting_url' => env('SBI_POSTING_URL', 'https://eissiwebuat.sbi.bank.in/gen6/gateway/thirdParty/wrapper/services'),

    'enquiry_url' => env('SBI_ENQUIRY_URL', 'https://eissiwebuat.sbi.bank.in/gen6/gateway/thirdParty/wrapper/services'),

    'ip' => env('SBI_PUBLIC_IP', '45.121.44.161'),

    'port' => env('SBI_REQUEST_PORT', '443'),




    'destination' => 'CMP',

    'txn_type' => env('SBI_TXN_TYPE','PAYMENT'),

    'posting_subtype' => env('SBI_POSTING_SUBTYPE','POSTING'),

    'enquiry_subtype' => env('SBI_ENQUIRY_SUBTYPE','ENQUIRY'),

    /*
    |--------------------------------------------------------------------------
    | Encryption Settings
    |--------------------------------------------------------------------------
    */

    'aes_algorithm' => 'AES-256-CBC',

    'signature_algorithm' => OPENSSL_ALGO_SHA256,

    /*
    |--------------------------------------------------------------------------
    | Key Files
    |--------------------------------------------------------------------------
    */

    'private_key' => env('PRIVATE_KEY_FILE'),

    'private_possword' => env('PRIVATE_POSSWORD'),

    'public_key' => env('APP_PUBLIC_KEY'),

    'sbi_public_key' => env('SBI_PUBLIC_KEY')

];