<?php

namespace Arup\SbiNextgenEis\Services;

/**
 * Class KeyFileService
 *
 * Handles SBI NextGen EIS digital signature operations.
 *
 * Responsibilities:
 * - Load corporate private key from PFX file.
 * - Generate SHA256 digital signatures.
 * - Sign payload without modifying its structure.
 * - Recursively sort payload keys before signing.
 * - Verify generated signatures locally.
 *
 * @package Arup\SbiNextgenEis\Services
 */
class KeyFileService
{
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
    protected $password;

    /**
     * Initialize private key configuration.
     *
     * Loads the corporate private key path and password
     * from the SBI NextGen EIS configuration.
     */
    public function __construct()
    {
        $config = config('sbi-nextgen-eis', []);

        $this->private_key = $config['private_key'];

        $this->password = $config['private_password'];
    }

    /**
     * Generate SHA256 digital signature for the given payload.
     *
     * When sorting is enabled, recursively sorts associative
     * array keys and converts the payload into JSON.
     *
     * When sorting is disabled, signs the original payload
     * directly and performs local signature verification.
     *
     * @param mixed $payload
     * @param bool $sorting
     *
     * @return string Base64 encoded digital signature.
     *
     * @throws \Exception
     */
    public function generateHash($payload, $sorting = true): string
    {
        if ($sorting) {
            $payload = $this->recursiveKsort($payload);

            $jsonData = json_encode(
                $payload,
                JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            );
        } else {
            $jsonData = $payload;
        }

        /*
        |--------------------------------------------------------------------------
        | Load Corporate Private Key
        |--------------------------------------------------------------------------
        */

        $pfxContent = file_get_contents($this->private_key);

        $certs = [];

        if (
            !openssl_pkcs12_read(
                $pfxContent,
                $certs,
                $this->password
            )
        ) {
            throw new \Exception('Unable to read private key file. Check password');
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
            throw new \Exception('Unable to load private key file');
        }

        /*
        |--------------------------------------------------------------------------
        | Generate Digital Signature
        |--------------------------------------------------------------------------
        */

        $signature = '';

        if (
            !openssl_sign(
                $jsonData,
                $signature,
                $privateKey,
                OPENSSL_ALGO_SHA256
            )
        ) {
            throw new \Exception('HASH generation failed');
        }

        $digiSign = base64_encode($signature);

        /*
        |--------------------------------------------------------------------------
        | Verify Signature Locally
        |--------------------------------------------------------------------------
        */

        if (!$sorting) {

            $publicCert = openssl_x509_read(
                $certs['cert']
            );

            $verify = openssl_verify(
                $jsonData,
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
        }

        return $digiSign;
    }

    /**
     * Sign the given payload without recursive key sorting.
     *
     * This method directly passes the original payload
     * to the digital signature generation process.
     *
     * @param mixed $payload
     *
     * @return string Base64 encoded digital signature.
     */
    public function sign($payload)
    {
        return $this->generateHash($payload, false);
    }

    /**
     * Recursively sort associative array keys.
     *
     * - Sorts associative array keys alphabetically.
     * - Preserves indexed array ordering.
     * - Recursively sorts nested associative arrays.
     *
     * @param array $array
     *
     * @return array
     */
    private function recursiveKsort(array $array): array
    {
        foreach ($array as $key => $value) {

            if (is_array($value)) {

                if (array_keys($value) !== range(0, count($value) - 1)) {
                    $array[$key] = $this->recursiveKsort($value);
                } else {

                    foreach ($value as $i => $row) {

                        if (is_array($row)) {
                            $value[$i] = $this->recursiveKsort($row);
                        }
                    }

                    $array[$key] = $value;
                }
            }
        }

        ksort($array);

        return $array;
    }
}
