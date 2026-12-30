# SBI NextGen EIS – Laravel Package

**SBI CMP NextGen EIS Payment Integration for Laravel Applications**

[![PHP](https://img.shields.io/badge/PHP-8.0%2B-blue.svg)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-8%2B-red.svg)](https://laravel.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

## Overview

`arup/sbi-nextgen-eis` is a Laravel package designed to integrate applications with the State Bank of India (SBI) CMP NextGen EIS Payment API.

The package provides a simplified interface for preparing beneficiary payment details, generating transaction references, creating digital signatures, encrypting payment requests, communicating with SBI APIs, and decrypting responses.

It is designed to make SBI payment integration easier, reusable, and maintainable across Laravel applications.

## Features

- SBI CMP NextGen EIS API integration.
- Multiple beneficiary transaction support.
- Automatic corporate reference number generation.
- Unique transaction request ID generation.
- SBI wrapper payload generation.
- Recursive associative array key sorting.
- SHA256 digital signature generation.
- Local digital signature verification.
- AES-256-GCM payload encryption.
- RSA public-key encryption for AES access tokens.
- Encrypted SBI response decryption.
- Laravel service container integration.
- Configurable SBI UAT and production environments.
- Fluent method chaining support.

## Requirements

- PHP 8.0 or higher.
- Laravel 8 or higher.
- PHP OpenSSL extension.
- Valid SBI CMP NextGen EIS corporate credentials.
- Corporate PFX certificate.
- SBI public encryption certificate.

## Installation

Install the package using Composer:

```bash
composer require arup/sbi-nextgen-eis
```

For development or testing:

```bash
composer require arup/sbi-nextgen-eis:@dev
```

## Configuration

### Publish Configuration

Publish the package configuration file:

```bash
php artisan vendor:publish --tag=sbi-nextgen-config
```

This command publishes:

```text
config/sbi-nextgen-eis.php
```

### Configuration File

The package configuration contains the following settings:

```php
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | SBI NextGen EIS Configuration
    |--------------------------------------------------------------------------
    */

    'source_id' => env('SBI_SOURCE_ID'),

    'corporate_code' => env('SBI_CORPORATE_CODE'),

    'corporate_product_code' => env('SBI_CORPORATE_PRODUCT_CODE'),

    'posting_url' => env(
        'SBI_POSTING_URL',
        'https://eissiwebuat.sbi.bank.in/gen6/gateway/thirdParty/wrapper/services'
    ),

    'destination' => 'CMP',

    'txn_type' => env('SBI_TXN_TYPE', 'PAYMENT'),

    'posting_subtype' => env('SBI_POSTING_SUBTYPE', 'POSTING'),

    /*
    |--------------------------------------------------------------------------
    | Certificate Configuration
    |--------------------------------------------------------------------------
    */

    'private_key' => env('PRIVATE_KEY_FILE'),

    'private_password' => env('PRIVATE_PASSWORD'),

    'sbi_public_key' => env('SBI_PUBLIC_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Payment Configuration
    |--------------------------------------------------------------------------
    */

    'currency' => env('SBI_CURRENCY', 'INR'),

];
```

### Environment Variables

Add the following variables to your application's `.env` file:

```env
# SBI Corporate Configuration

SBI_SOURCE_ID=
SBI_CORPORATE_CODE=
SBI_CORPORATE_PRODUCT_CODE=

# SBI API Configuration

SBI_POSTING_URL=https://eissiwebuat.sbi.bank.in/gen6/gateway/thirdParty/wrapper/services

SBI_TXN_TYPE=PAYMENT
SBI_POSTING_SUBTYPE=POSTING

# Default Currency

SBI_CURRENCY=INR

# Certificate Configuration

PRIVATE_KEY_FILE=storage/app/certificate/sbi/private_key.pfx

PRIVATE_PASSWORD=

SBI_PUBLIC_KEY=storage/app/certificate/sbi/SBI_Public_UAT.cer
```

**Important:** The environment variable names must match the keys used in your published configuration file. If your package currently uses `PRIVATE_POSSWORD`, keep that name consistently until you update the implementation.

### Configuration Cache

After changing environment variables, clear the configuration cache:

```bash
php artisan config:clear
```

## Import the Package

The package supports two ways to access the `SbiNextgen` class.

### Option 1: Using Full Namespace

```php
use Arup\SbiNextgenEis\SbiNextgen;
```

### Option 2: Using Global Class Alias

```php
use SbiNextgen;
```

The global alias must be registered through the package's Composer autoload configuration.

Both approaches allow you to access the same package functionality.

## Basic Usage

### 1. Prepare Beneficiary Data

The package accepts an array of beneficiary payment records.

Example:

```php
$beneficiaries = [

    [
        'paymentMethodName' => 'NEFT',
        'paymentAmount' => '1500.00',
        'payableCurrency' => 'INR',

        'beneAccNo' => 'XXXXXXXXXXXX',
        'beneName' => 'Rahul Sharma',

        'paymentInstruction1' => 'Project Payment',

        'bicCode' => 'SBIN0001234',
        'beneAddress1' => 'Kolkata',

        'debitAccountNumber' => 'XXXXXXXXXXXX',

        'executionDate' => '2027-01-05',
        'beneCode' => 'BEN001',

        'remarks' => 'Payment against project bill',

        'paymentInstruction2' => '',
        'paymentInstruction3' => '',
        'paymentInstruction4' => '',

        'bankSortCode' => '',
        'intermediaryBankBICCode' => '',
        'dealNumber' => '',

        'beneAddress2' => 'West Bengal',
        'beneAddress3' => 'India',

        'remittanceCode' => '',
        'chargeBournedBy' => 'OUR',
    ],

];
```

The values above are illustrative. Use actual beneficiary details and field formats approved by SBI.

### 2. Generate Beneficiary Details

```php
$result = SbiNextgen::generateBeneficiaryDetails(
    $beneficiaries
);
```

This processes the beneficiary records and generates the corresponding transaction details.

### 3. Get Beneficiary Details

```php
$beneficiaryDetails = SbiNextgen::generateBeneficiaryDetails(
    $beneficiaries
)->getBeneficiaryDetails();
```

### 4. Generate Transaction Creation Request

```php
$transactionDetails = SbiNextgen::generateBeneficiaryDetails(
    $beneficiaries
)->getTransactionDetails();
```

### 5. Generate Complete SBI Payload

```php
$payload = SbiNextgen::generateBeneficiaryDetails(
    $beneficiaries
)->getPayload();
```

### 6. Send Payment Request

```php
$response = SbiNextgen::generateBeneficiaryDetails(
    $beneficiaries
)->send();
```

This initiates the payment posting workflow.

## Beneficiary Payment Payload Fields

Each beneficiary transaction supports the following fields.

| Field | Description | Type |
|---|---|---|
| `paymentMethodName` | Payment method name, such as NEFT or RTGS | Required |
| `paymentAmount` | Amount to transfer | Required |
| `payableCurrency` | Payment currency | Required / Default |
| `beneAccNo` | Beneficiary bank account number | Required |
| `beneName` | Beneficiary account holder name | Required |
| `paymentInstruction1` | Primary payment instruction | Required |
| `bicCode` | Beneficiary bank BIC / IFSC code as applicable | Required |
| `beneAddress1` | Primary beneficiary address | Required |
| `debitAccountNumber` | Corporate debit account number | Required |
| `corporateRefNo` | Unique corporate transaction reference | Auto Generated |
| `executionDate` | Scheduled execution date | Optional |
| `beneCode` | Registered beneficiary code | Optional |
| `remarks` | Additional payment remarks | Optional |
| `paymentInstruction2` | Additional payment instruction | Optional |
| `paymentInstruction3` | Additional payment instruction | Optional |
| `paymentInstruction4` | Additional payment instruction | Optional |
| `bankSortCode` | Beneficiary bank sort code | Optional |
| `intermediaryBankBICCode` | Intermediary bank BIC code | Optional |
| `dealNumber` | Foreign exchange deal reference | Optional |
| `beneAddress2` | Additional beneficiary address | Optional |
| `beneAddress3` | Additional beneficiary address | Optional |
| `remittanceCode` | Remittance purpose or classification code | Optional |
| `chargeBournedBy` | Party responsible for transaction charges | Optional |

**Note:** Required labels above reflect the fields directly accessed by the current package implementation. Actual mandatory and conditional requirements must be confirmed against SBI's payment-method-specific field specification.

### Automatic Corporate Reference Generation

The package automatically generates a unique `corporateRefNo` for each beneficiary.

You do not need to provide this field manually.

### Currency Configuration

If `payableCurrency` is not provided, the package uses the configured default currency.

```php
'currency' => env('SBI_CURRENCY', 'INR'),
```

### Optional Field Handling

The package removes optional fields when their values are `null` or empty strings.

For example:

```php
'paymentInstruction2' => '',
'remarks' => null,
```

These fields will not be included in the generated beneficiary transaction object.

## Multiple Beneficiary Support

Multiple beneficiary transactions can be included in a single posting request.

Example:

```php
$beneficiaries = [

    [
        'paymentMethodName' => 'NEFT',
        'paymentAmount' => '1500.00',
        'payableCurrency' => 'INR',
        'beneAccNo' => 'XXXXXXXXXXXX',
        'beneName' => 'Rahul Sharma',
        'paymentInstruction1' => 'Project Payment',
        'bicCode' => 'SBIN0001234',
        'beneAddress1' => 'Kolkata',
        'debitAccountNumber' => 'XXXXXXXXXXXX',
    ],

    [
        'paymentMethodName' => 'NEFT',
        'paymentAmount' => '2500.00',
        'payableCurrency' => 'INR',
        'beneAccNo' => 'YYYYYYYYYYYY',
        'beneName' => 'Amit Sharma',
        'paymentInstruction1' => 'Project Payment',
        'bicCode' => 'SBIN0005678',
        'beneAddress1' => 'Howrah',
        'debitAccountNumber' => 'XXXXXXXXXXXX',
    ],

];
```

Generate and submit the transactions:

```php
$response = SbiNextgen::generateBeneficiaryDetails(
    $beneficiaries
)->send();
```

Each beneficiary receives a separate corporate reference number.

## SBI Transaction Request Structure

The package generates the following logical wrapper structure:

```json
{
    "EIS_PAYLOAD": {
        "TransactionCreationRequest": {
            "uniqueRequestId": "GENERATED_REQUEST_ID",
            "corporateCode": "CORPORATE_CODE",
            "corporateProductCode": "PRODUCT_CODE",
            "transactionDetails": [
                {
                    "paymentMethodName": "NEFT",
                    "paymentAmount": "1500.00",
                    "payableCurrency": "INR",
                    "beneAccNo": "XXXXXXXXXXXX",
                    "beneName": "Rahul Sharma",
                    "corporateRefNo": "GENERATED_REFERENCE"
                }
            ]
        },
        "HASH": "GENERATED_HASH"
    },
    "SOURCE_ID": "SOURCE_ID",
    "DESTINATION": "CMP",
    "TXN_TYPE": "PAYMENT",
    "TXN_SUB_TYPE": "POSTING"
}
```

This is an illustrative structure. Actual transaction fields depend on the beneficiary input and configured SBI parameters.

## Reference Number Generation

The package generates two types of identifiers:

### Unique Request ID

Identifies the complete SBI transaction creation request.

### Corporate Reference Number

Identifies an individual beneficiary transaction.

### API Request Reference Number

Identifies the wrapper API request.

The reference generation format is:

```text
SBI + SOURCE_ID + YY + JULIAN_DAY + HHMMSSmmm + SEQUENCE
```

Where:

- `SBI`: Fixed SBI prefix.
- `SOURCE_ID`: Configured source identifier.
- `YY`: Last two digits of the year.
- `JULIAN_DAY`: Three-digit day of the year.
- `HHMMSSmmm`: Current time including milliseconds.
- `SEQUENCE`: Three-digit random number.

## Digital Signature

The package uses the corporate PFX certificate to generate a digital signature.

Signature generation uses:

```php
openssl_sign(
    $payload,
    $signature,
    $privateKey,
    OPENSSL_ALGO_SHA256
);
```

The generated signature is Base64 encoded.

The package also supports local signature verification using the public certificate extracted from the PFX file.

## Payload Encryption

The package encrypts the SBI request payload using AES-256-GCM.

The AES encryption key is encrypted using SBI's public certificate through RSA public-key encryption.

The encrypted request and encrypted AES key are used for secure communication with SBI.

## API Communication

The package uses Laravel HTTP Client to submit payment requests.

The wrapper request contains:

- `REQUEST_REFERENCE_NUMBER`
- `REQUEST`
- `DIGI_SIGN`

The encrypted AES key is provided through the `AccessToken` HTTP header.

The configured posting endpoint is used for API communication.

## Response Handling

The package receives the SBI API response and checks for the encrypted `RESPONSE` field.

When available, the encrypted response is decrypted using the AES key generated for the request.

The decrypted response is stored internally by the posting service.

Example:

```php
$response = SbiNextgen::generateBeneficiaryDetails(
    $beneficiaries
)->send();
```

The exact response structure and transaction status fields depend on the SBI API response.

## Internal Service Architecture

The package uses dedicated service classes.

### SbiNextgen

Main package entry point.

Responsibilities:

- Validate configuration.
- Initialize the helper service.
- Handle static method calls.
- Forward method calls to the helper.

### SbiNextgenHelper

Provides the main interface for beneficiary and posting operations.

### SbiConfigValidation

Validates required configuration values and certificate files.

### BeneficiaryServices

Processes beneficiary payment records and generates transaction details.

### PostingServices

Prepares SBI transaction requests, generates payloads, and manages API posting operations.

### KeyFileService

Handles PFX certificate loading, SHA256 signature generation, payload sorting, and local signature verification.

### SignatureService

Provides an alternative digital signature implementation.

### EncryptionService

Handles AES-256-GCM encryption, RSA access-token generation, and response decryption.

### ApiService

Handles HTTP communication with the SBI API.

### ReferenceGenerateService

Generates unique SBI reference identifiers.

## Payment Posting Workflow

The general processing workflow is:

1. Validate SBI configuration.
2. Initialize package services.
3. Receive beneficiary records.
4. Generate beneficiary transaction details.
5. Generate corporate reference numbers.
6. Generate unique request ID.
7. Build TransactionCreationRequest.
8. Generate HASH.
9. Prepare the SBI wrapper payload.
10. Generate digital signature.
11. Generate AES encryption key.
12. Encrypt the request using AES-256-GCM.
13. Encrypt the AES key using SBI public certificate.
14. Send the encrypted request to SBI.
15. Receive SBI response.
16. Decrypt the response when available.

## Exception Handling

You can handle package errors using Laravel's standard exception handling.

Example:

```php
use Arup\SbiNextgenEis\SbiNextgen;

try {

    $response = SbiNextgen::generateBeneficiaryDetails(
        $beneficiaries
    )->send();

} catch (\Throwable $e) {

    report($e);

    return response()->json([
        'success' => false,
        'message' => 'Unable to process SBI payment request.',
    ], 500);
}
```

Avoid exposing sensitive cryptographic information in application responses.

## Security Recommendations

- Keep PFX files in protected storage.
- Never commit private keys or passwords to Git.
- Never expose AES keys or access tokens.
- Always use HTTPS.
- Keep UAT and production credentials separate.
- Protect certificate files using appropriate filesystem permissions.
- Avoid logging complete encrypted requests or sensitive response data.
- Validate beneficiary details before submitting payments.
- Prevent duplicate payment submissions using appropriate application-level controls.

## Troubleshooting

### Configuration Not Found

Check the published configuration file and environment variables.

```bash
php artisan config:clear
```

### Private Key File Not Found

Check the configured PFX file path and filesystem permissions.

### Unable to Read Private Key

Verify the PFX password and certificate integrity.

### Signature Verification Failed

Check:

- Private key and certificate compatibility.
- Payload consistency.
- SHA256 algorithm configuration.
- JSON serialization and encoding.
- OpenSSL configuration.

### Encryption Failed

Check:

- SBI public certificate validity.
- Certificate readability.
- AES key length.
- AES-GCM parameters.
- RSA padding and digest compatibility with SBI's integration specification.

## Development

Clone the repository:

```bash
git clone https://github.com/your-username/sbi-nextgen-eis.git

cd sbi-nextgen-eis
```

Install dependencies:

```bash
composer install
```

## License

This package is distributed under the MIT License.

See the `LICENSE` file for more information.

## Author

**Arup Maity**

Laravel & PHP Developer

## Support

For issues, bugs, or integration assistance, please open an issue in the package repository.

---

**SBI NextGen EIS – Laravel Payment Integration Package**

Built to simplify secure SBI CMP NextGen EIS payment integration in Laravel applications.