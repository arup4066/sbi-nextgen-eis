<?php

namespace Arup\SbiNextgenEis\Services;

use RuntimeException;

class EncryptionService
{
    /**
     * SBI public certificate file path.
     */
    private string $sbiPublicKey;

    /**
     * Initialize encryption service.
     */
    public function __construct()
    {
        $this->sbiPublicKey = config('sbi-nextgen-eis.sbi_public_key');
    }

    /**
     * Encrypt SBI request payload using AES-256-GCM.
     *
     * @return object
     */
    public function encryptPayload(string $payload): object
    {
        $aesKey = $this->generateAESKey();

        // SBI Java Sample
        $iv = substr($aesKey, 0, 12);

        $tag = '';

        $encryptedPayload = openssl_encrypt(
            $payload,
            'aes-256-gcm',
            $aesKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        if ($encryptedPayload === false) {
            throw new RuntimeException('Payload encryption failed');
        }

        return (object) [
            'payload' => base64_encode($encryptedPayload . $tag),
            'accessToken' => $this->generateAccessToken($aesKey),
            'aesKey' => $aesKey,
        ];
    }

    /**
     * Generate RSA encrypted AES access token.
     */
    public function generateAccessToken(string $aesKey): string
    {
        $publicKeyContent = file_get_contents($this->sbiPublicKey);

        if ($publicKeyContent === false) {
            throw new RuntimeException(
                'Unable to read SBI public certificate'
            );
        }

        $publicKey = openssl_pkey_get_public($publicKeyContent);

        if (!$publicKey) {
            throw new RuntimeException(
                'Unable to load SBI public certificate'
            );
        }

        $encryptedAesKey = '';

        if (!openssl_public_encrypt(
            $aesKey,
            $encryptedAesKey,
            $publicKey,
            OPENSSL_PKCS1_OAEP_PADDING
        )) {
            $errors = [];

            while ($message = openssl_error_string()) {
                $errors[] = $message;
            }

            throw new RuntimeException(
                'AES key encryption failed: ' . implode(' | ', $errors)
            );
        }

        return base64_encode($encryptedAesKey);
    }

    /**
     * Generate a 32-character AES key.
     */
    public function generateAESKey(): string
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';

        $key = '';

        for ($i = 0; $i < 32; $i++) {
            $key .= $chars[random_int(0, strlen($chars) - 1)];
        }

        return $key;
    }

    /**
     * Decrypt SBI response using AES-256-GCM.
     */
    public function decryptResponse(
        string $encryptedResponse,
        string $aesKey
    ): string {

        // SBI Java logic
        $iv = substr($aesKey, 0, 12);

        $decoded = base64_decode($encryptedResponse, true);

        if ($decoded === false || strlen($decoded) < 16) {
            throw new RuntimeException(
                'Invalid encrypted SBI response'
            );
        }

        $tag = substr($decoded, -16);

        $cipherText = substr($decoded, 0, -16);

        $decrypted = openssl_decrypt(
            $cipherText,
            'aes-256-gcm',
            $aesKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tag
        );

        if ($decrypted === false) {
            throw new RuntimeException(
                'Unable to decrypt SBI response'
            );
        }

        return $decrypted;
    }
}
