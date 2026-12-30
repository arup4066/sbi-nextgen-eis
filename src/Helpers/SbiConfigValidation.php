<?php

namespace Arup\SbiNextgenEis\Helpers;

use RuntimeException;

class SbiConfigValidation
{
    /**
     * Validate SBI NextGen EIS configuration.
     *
     * @throws RuntimeException
     */
    public function validate(): bool
    {
        $config = config('sbi-nextgen-eis', []);

        $this->validateRequiredConfig($config);

        $this->validatePrivateKeyFile($config['private_key']);

        $this->validatePublicKeyFile($config['sbi_public_key']);

        return true;
    }

    /**
     * Validate required configuration values.
     */
    private function validateRequiredConfig(array $config): void
    {
        $required = [
            'source_id'             => 'SBI source ID',
            'corporate_code'        => 'Corporate code',
            'corporate_product_code'=> 'Corporate product code',
            'private_key'           => 'Private key file',
            'private_password'      => 'Private key password',
            'sbi_public_key'        => 'SBI public key file',
            'posting_url'           => 'SBI posting url',
        ];

        foreach ($required as $key => $label) {

            if (empty($config[$key])) {
                throw new RuntimeException(
                    "{$label} is required. Please configure '{$key}' in the sbi-nextgen-eis configuration file."
                );
            }
        }
    }

    /**
     * Validate corporate private key file.
     */
    private function validatePrivateKeyFile(string $filePath): void
    {
        if (!is_file($filePath)) {
            throw new RuntimeException(
                "Private key file not found: {$filePath}"
            );
        }

        if (!is_readable($filePath)) {
            throw new RuntimeException(
                "Unable to read private key file: {$filePath}"
            );
        }
    }

    /**
     * Validate SBI public key file.
     */
    private function validatePublicKeyFile(string $filePath): void
    {
        if (!is_file($filePath)) {
            throw new RuntimeException(
                "SBI public key file not found: {$filePath}"
            );
        }

        if (!is_readable($filePath)) {
            throw new RuntimeException(
                "Unable to read SBI public key file: {$filePath}"
            );
        }
    }
}
