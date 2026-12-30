<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SBI NextGen EIS - UAT Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration settings required to integrate with SBI CMP NextGen EIS
    | payment services in the UAT (User Acceptance Testing) environment.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Corporate & Application Details
    |--------------------------------------------------------------------------
    */

    // Unique source identifier provided by SBI.
    'source_id' => env('SBI_SOURCE_ID'),

    // Corporate code registered with SBI CMP.
    'corporate_code' => env('SBI_CORPORATE_CODE'),

    // Corporate product code assigned by SBI.
    'corporate_product_code' => env('SBI_CORPORATE_PRODUCT_CODE'),

    'currency' => env('CURRENCY','INR'),


    /*
    |--------------------------------------------------------------------------
    | API Endpoint Configuration
    |--------------------------------------------------------------------------
    */

    // SBI NextGen EIS UAT payment posting API endpoint.
    'posting_url' => env(
        'SBI_POSTING_URL',
        'https://eissiwebuat.sbi.bank.in/gen6/gateway/thirdParty/wrapper/services'
    ),

    // Destination system identifier.
    'destination' => 'CMP',

    // Transaction type (e.g. PAYMENT).
    'txn_type' => env('SBI_TXN_TYPE', 'PAYMENT'),

    // Posting transaction subtype (e.g. POSTING).
    'posting_subtype' => env('SBI_POSTING_SUBTYPE', 'POSTING'),


    /*
    |--------------------------------------------------------------------------
    | Cryptographic Key Configuration
    |--------------------------------------------------------------------------
    |
    | File paths and credentials used for request encryption,
    | digital signature generation and secure communication.
    |
    */

    // Corporate private key file path (.pfx / .pem).
    'private_key' => env('PRIVATE_KEY_FILE'),

    // Password for accessing the corporate private key.
    'private_password' => env('PRIVATE_POSSWORD'),

    // SBI public certificate file path (.cer / .pem).
    'sbi_public_key' => env('SBI_PUBLIC_KEY'),

];
