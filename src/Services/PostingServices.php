<?php

namespace Arup\SbiNextgenEis\Services;

use Arup\SbiNextgenEis\Services\ReferenceGenerateService;
use Arup\SbiNextgenEis\Services\KeyFileService;
use Arup\SbiNextgenEis\Services\EncryptionService;

/**
 * Class PostingServices
 *
 * Handles SBI NextGen EIS payment posting operations.
 *
 * Responsibilities:
 * - Initialize SBI posting configuration.
 * - Manage beneficiary transaction details.
 * - Generate unique transaction request identifiers.
 * - Prepare TransactionCreationRequest payload.
 * - Generate digital signature and HASH.
 * - Encrypt payment request payload.
 * - Bind all required request parameters.
 * - Send encrypted payment request to SBI API.
 * - Decrypt and store SBI API response.
 *
 * @package Arup\SbiNextgenEis\Services
 */
class PostingServices
{
    /*
    |--------------------------------------------------------------------------
    | Service Properties
    |--------------------------------------------------------------------------
    */

    /**
     * Beneficiary service instance.
     *
     * @var mixed
     */
    private $beneficiaries;

    /**
     * SBI source identifier.
     *
     * @var string
     */
    private string $source_id;

    /**
     * Corporate identification code.
     *
     * @var string
     */
    private string $corporate_code;

    /**
     * Corporate product identification code.
     *
     * @var string
     */
    private string $corporate_product_code;

    /**
     * Transaction type.
     *
     * @var string
     */
    private string $txn_type;

    /**
     * Destination system identifier.
     *
     * @var string
     */
    private string $destination;

    /**
     * Posting transaction subtype.
     *
     * @var string
     */
    private string $posting_subtype;

    /**
     * Unique SBI request identifier.
     *
     * @var string
     */
    private string $unique_request_id;

    /**
     * API request reference number.
     *
     * @var string
     */
    private string $request_reference_number;

    /**
     * Decrypted SBI API response.
     *
     * @var mixed
     */
    private $response;

    /**
     * Digital signature service instance.
     *
     * @var KeyFileService
     */
    protected KeyFileService $keyService;

    /**
     * Encryption and decryption service instance.
     *
     * @var EncryptionService
     */
    protected EncryptionService $encryptionService;

    /**
     * SBI API communication service instance.
     *
     * @var ApiService
     */
    protected ApiService $apiService;


    /*
    |--------------------------------------------------------------------------
    | Constructor
    |--------------------------------------------------------------------------
    */

    /**
     * Initialize posting services and SBI configuration.
     *
     * @param KeyFileService $keyFileService
     * @param EncryptionService $encryptionService
     * @param ApiService $apiService
     */
    public function __construct(
        KeyFileService $keyFileService,
        EncryptionService $encryptionService,
        ApiService $apiService
    ) {
        $config = config('sbi-nextgen-eis', []);

        $this->source_id = $config['source_id'];
        $this->corporate_code = $config['corporate_code'];
        $this->corporate_product_code = $config['corporate_product_code'];
        $this->txn_type = $config['txn_type'];
        $this->destination = $config['destination'];
        $this->posting_subtype = $config['posting_subtype'];

        $this->keyService = $keyFileService;
        $this->encryptionService = $encryptionService;
        $this->apiService = $apiService;
    }


    /*
    |--------------------------------------------------------------------------
    | Beneficiary Service
    |--------------------------------------------------------------------------
    */

    /**
     * Set beneficiary service instance.
     *
     * Provides access to generated beneficiary transaction details.
     *
     * @param mixed $beneficiaries_class_data
     *
     * @return void
     */
    public function setBeneficiaryService($beneficiaries_class_data)
    {
        $this->beneficiaries = $beneficiaries_class_data;
    }


    /*
    |--------------------------------------------------------------------------
    | Payload Generation
    |--------------------------------------------------------------------------
    */

    /**
     * Generate complete SBI EIS wrapper payload.
     *
     * Generates TransactionCreationRequest, calculates its HASH
     * and prepares the final EIS wrapper request structure.
     *
     * @return object
     */
    private function generatePayload()
    {
        $transactionCreation = $this->getTransactionCreation();

        $payloadData = json_decode(json_encode($transactionCreation), true);

        $hash = $this->keyService->generateHash($payloadData);

        $wrapperPayload = (object) [

            "EIS_PAYLOAD" => (object) [

                "TransactionCreationRequest" => $transactionCreation,
                "HASH" => $hash
            ],

            "SOURCE_ID"   => $this->source_id,
            "DESTINATION" => $this->destination,
            "TXN_TYPE"    => $this->txn_type,
            "TXN_SUB_TYPE" => $this->posting_subtype
        ];

        return $wrapperPayload;
    }

    /**
     * Generate transaction creation request.
     *
     * Prepares the corporate information, unique request ID
     * and beneficiary transaction details.
     *
     * @return object
     */
    public function getTransactionCreation()
    {
        $transactionCreation = (object) [

            'uniqueRequestId' => $this->generateUniqueRequestId(),

            'corporateCode' => $this->corporate_code,

            'corporateProductCode' => $this->corporate_product_code,

            'transactionDetails' => $this->beneficiaries->getBeneficiaryDetails()
        ];

        return $transactionCreation;
    }

    /**
     * Get the complete SBI wrapper payload.
     *
     * @return object
     */
    public function getPayload()
    {
        return $this->generatePayload();
    }


    /*
    |--------------------------------------------------------------------------
    | Request Payload Binding
    |--------------------------------------------------------------------------
    */

    /**
     * Bind and prepare SBI request payload.
     *
     * Generates the wrapper payload, digital signature,
     * encrypted request, access token and reference number.
     *
     * @return object{
     *     requestReferenceNumber: string,
     *     payload: string,
     *     digitalSignature: string,
     *     accessToken: string,
     *     aesKey: string
     * }
     */
    protected function bindRequestPayload(): object
    {
        $wrapperPayload = $this->generatePayload();

        $payloadJson = json_encode(
            $wrapperPayload,
            JSON_UNESCAPED_SLASHES
        );

        $digitalSignature = $this->keyService->sign($payloadJson);

        $encrypted = $this->encryptionService->encryptPayload($payloadJson);

        $requestReferenceNumber = $this->requestReferenceNumber();

        return (object) [
            'requestReferenceNumber' => $requestReferenceNumber,
            'payload' => $encrypted->payload,
            'digitalSignature' => $digitalSignature,
            'accessToken' => $encrypted->accessToken,
            'aesKey' => $encrypted->aesKey,
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | Payment Posting Request
    |--------------------------------------------------------------------------
    */

    /**
     * Generate, encrypt and send payment posting request to SBI.
     *
     * Processing steps:
     * - Generate complete wrapper payload.
     * - Convert payload into JSON.
     * - Generate digital signature.
     * - Encrypt request payload.
     * - Generate request reference number.
     * - Send request to SBI API.
     * - Decrypt SBI response when available.
     * - Store decrypted response.
     *
     * @return $this
     */
    public function sendRequest()
    {
        $bind = $this->bindRequestPayload();

        $response = $this->apiService->send(
            $bind->requestReferenceNumber,
            $bind->payload,
            $bind->digitalSignature,
            $bind->accessToken
        );

        $responseData = $response->json();

        $decryptedResponse = null;

        if (!empty($responseData['RESPONSE'])) {

            $decryptedResponse = $this->encryptionService->decryptResponse(
                $responseData['RESPONSE'],
                $bind->aesKey
            );
        }

        $this->response = $decryptedResponse;

        return $this;
    }


    /*
    |--------------------------------------------------------------------------
    | Reference Number Generation
    |--------------------------------------------------------------------------
    */

    /**
     * Generate unique SBI transaction request identifier.
     *
     * Reuses the previously generated identifier if available.
     *
     * @return string
     */
    private function generateUniqueRequestId(): string
    {
        if (!empty($this->unique_request_id)) {

            return $this->unique_request_id;
        }

        $reference = new ReferenceGenerateService();

        return $this->unique_request_id = $reference->generate($this->source_id);
    }

    /**
     * Generate SBI API request reference number.
     *
     * Reuses the previously generated reference number if available.
     *
     * @return string
     */
    private function requestReferenceNumber(): string
    {
        if (!empty($this->request_reference_number)) {

            return $this->request_reference_number;
        }

        $reference = new ReferenceGenerateService();

        return $this->request_reference_number = $reference->generate($this->source_id);
    }
}
