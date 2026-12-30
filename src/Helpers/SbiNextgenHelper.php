<?php

namespace Arup\SbiNextgenEis\Helpers;

use Arup\SbiNextgenEis\Services\BeneficiaryServices;
use Arup\SbiNextgenEis\Services\PostingServices;

/**
 * Class SbiNextgenHelper
 *
 * Main helper class for SBI NextGen EIS operations.
 *
 * Provides a unified interface to manage beneficiary details,
 * prepare payment transaction payloads and communicate with
 * SBI NextGen EIS payment posting services.
 *
 * Responsibilities:
 * - Initialize beneficiary and posting services.
 * - Generate beneficiary payment details.
 * - Prepare SBI transaction creation payload.
 * - Retrieve generated beneficiary details.
 * - Send payment posting requests.
 * - Provide customized debug information.
 *
 * @package Arup\SbiNextgenEis\Helpers
 */
class SbiNextgenHelper
{
    /*
    |--------------------------------------------------------------------------
    | Service Properties
    |--------------------------------------------------------------------------
    */

    /**
     * Beneficiary service instance.
     *
     * Handles beneficiary data processing and transaction details.
     *
     * @var BeneficiaryServices
     */
    protected BeneficiaryServices $beneficiaryServices;

    /**
     * Posting service instance.
     *
     * Handles SBI payment payload generation and API requests.
     *
     * @var PostingServices
     */
    protected PostingServices $postingServices;


    /*
    |--------------------------------------------------------------------------
    | Constructor
    |--------------------------------------------------------------------------
    */

    /**
     * Initialize SBI NextGen EIS services.
     *
     * Injects beneficiary and posting service dependencies
     * and establishes the connection between helper and posting services.
     *
     * @param BeneficiaryServices $beneficiaryServices
     * @param PostingServices $postingServices
     */
    public function __construct(
        BeneficiaryServices $beneficiaryServices,
        PostingServices $postingServices
    ) {
        $this->beneficiaryServices = $beneficiaryServices;
        $this->postingServices = $postingServices;

        // Inject current helper into posting service.
        $this->postingServices->setBeneficiaryService($this);
    }


    /*
    |--------------------------------------------------------------------------
    | Beneficiary Management
    |--------------------------------------------------------------------------
    */

    /**
     * Generate beneficiary payment details.
     *
     * Processes the provided beneficiary records and prepares
     * structured transaction details for SBI payment posting.
     *
     * @param array $beneficiaries
     *
     * @return self
     */
    public function generateBeneficiaryDetails(
        array $beneficiaries = []
    ): self {
        $this->beneficiaryServices->manage($beneficiaries);

        return $this;
    }


    /*
    |--------------------------------------------------------------------------
    | Transaction Payload Management
    |--------------------------------------------------------------------------
    */

    /**
     * Get complete SBI request payload.
     *
     * Generates and returns the complete SBI EIS wrapper payload,
     * including transaction creation details and digital HASH.
     *
     * @return mixed
     */
    public function getPayload()
    {
        return $this->postingServices->getPayload();
    }

    /**
     * Get transaction creation details.
     *
     * Returns the transaction creation structure containing
     * corporate information and beneficiary transaction details.
     *
     * @return mixed
     */
    public function getTransactionDetails()
    {
        return $this->postingServices->getTransactionCreation();
    }


    /*
    |--------------------------------------------------------------------------
    | Payment Posting
    |--------------------------------------------------------------------------
    */

    /**
     * Send payment posting request to SBI.
     *
     * Generates the required request payload, signs and encrypts
     * the request, sends it to SBI and processes the response.
     *
     * @return self
     */
    public function send(): self
    {
        $this->postingServices->sendRequest();

        return $this;
    }


    /*
    |--------------------------------------------------------------------------
    | Beneficiary Information
    |--------------------------------------------------------------------------
    */

    /**
     * Get generated beneficiary details.
     *
     * Returns the processed beneficiary transaction list.
     *
     * @return array
     */
    public function getBeneficiaryDetails(): array
    {
        return $this->beneficiaryServices->getList();
    }


    /*
    |--------------------------------------------------------------------------
    | Debug Information
    |--------------------------------------------------------------------------
    */

    /**
     * Customize object debug output.
     *
     * Returns selected beneficiary information when
     * the helper object is inspected using debugging tools.
     *
     * @return array
     */
    public function __debugInfo(): array
    {
        return [
            'beneficiary_list' => $this->getBeneficiaryDetails()
        ];
    }
}
