<?php

namespace Arup\SbiNextgenEis\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ApiService
{
    /**
     * SBI NextGen EIS posting API URL.
     */
    protected string $postingUrl;

    /**
     * Initialize API service.
     */
    public function __construct()
    {
        $this->postingUrl = config('sbi-nextgen-eis.posting_url');
    }

    /**
     * Send payment posting request to SBI.
     *
     * @throws \Illuminate\Http\Client\ConnectionException
     */
    public function send(
        string $requestReferenceNumber,
        string $request,
        string $digitalSignature,
        string $accessToken
    ): Response {

        $payload = [
            'REQUEST_REFERENCE_NUMBER' => $requestReferenceNumber,
            'REQUEST'                  => $request,
            'DIGI_SIGN'                => $digitalSignature,
        ];

        return Http::timeout(120)
            ->withHeaders([
                'Content-Type' => 'application/json',
                'AccessToken'  => $accessToken,
            ])
            ->post($this->postingUrl, $payload);
    }
}
