<?php

namespace Arup\SbiNextgenEis\Services;

/**
 * Class SignatureService
 *
 * Handles digital signature generation and verification
 * for SBI NextGen EIS payment requests.
 *
 * Responsibilities:
 * - Load corporate private key from PFX certificate.
 * - Read private key using configured password.
 * - Generate SHA256 digital signature.
 * - Encode digital signature using Base64.
 * - Verify generated signature locally.
 * - Collect OpenSSL errors when verification fails.
 *
 * @package Arup\SbiNextgenEis\Services
 */
class SignatureService
{
    /*
    |--------------------------------------------------------------------------
    | Private Key Configuration
    |--------------------------------------------------------------------------
    */

    /**
     * Corporate private key file path.
     *
     * @var string
     */
    protected $private_key;

    /**
     * Password for accessing the private key file.
     *
     * @var string
     */
    protected $possword;


    /*
    |--------------------------------------------------------------------------
    | Constructor
    |--------------------------------------------------------------------------
    */

    /**
     * Initialize private key configuration.
     *
     * Loads the private key file path and password
     * from the SBI NextGen EIS configuration.
     */
    public function __construct()
    {
        $config = config('sbi-nextgen-eis', []);

        $this->private_key = $config['private_key'];

        $this->possword = $config['private_possword'];
    }


    /*
    |--------------------------------------------------------------------------
    | Digital Signature Generation
    |--------------------------------------------------------------------------
    */

    /**
     * Generate SHA256 digital signature for the given payload.
     *
     * Processing steps:
     * - Read corporate PFX certificate.
     * - Extract private key and public certificate.
     * - Initialize the private key.
     * - Generate SHA256 digital signature.
     * - Encode signature using Base64.
     * - Verify generated signature locally.
     *
     * @param string $payload
     *
     * @return string Base64 encoded digital signature.
     *
     * @throws \Exception
     * @throws \RuntimeException
     */
    public function sign(string $payload): string
    {
        /*
        |--------------------------------------------------------------------------
        | Read Private Key Certificate
        |--------------------------------------------------------------------------
        */

        $pfxContent = file_get_contents($this->private_key);

        $certs = [];

        if (
            !openssl_pkcs12_read(
                $pfxContent,
                $certs,
                $this->possword
            )
        ) {
            throw new \Exception('Unable to read private key file. Check password');
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Private Key and Certificate
        |--------------------------------------------------------------------------
        */

        if (
            !isset($certs['pkey']) ||
            !isset($certs['cert'])
        ) {
            throw new \Exception(
                'Private key or certificate missing in private key file'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Initialize Private Key
        |--------------------------------------------------------------------------
        */

        $privateKey = openssl_pkey_get_private(
            $certs['pkey']
        );

        if (!$privateKey) {
            throw new \Exception(
                'Unable to load private key file'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Generate Digital Signature
        |--------------------------------------------------------------------------
        */

        $signature = '';

        if (
            !openssl_sign(
                $payload,
                $signature,
                $privateKey,
                OPENSSL_ALGO_SHA256
            )
        ) {
            throw new \Exception(
                'Digital signature generation failed'
            );
        }

        $digiSign = base64_encode($signature);

        /*
        |--------------------------------------------------------------------------
        | Local Signature Verification
        |--------------------------------------------------------------------------
        */

        $publicCert = openssl_x509_read(
            $certs['cert']
        );

        $verify = openssl_verify(
            $payload,
            base64_decode($digiSign),
            $publicCert,
            OPENSSL_ALGO_SHA256
        );

        if ($verify !== 1) {

            $errors = [];

            while ($msg = openssl_error_string()) {
                $errors[] = $msg;
            }

            throw new \RuntimeException(
                'Local signature verification failed: ' . implode(' | ', $errors)
            );
        }

        return $digiSign;
    }
}
