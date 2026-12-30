<?php

namespace Arup\SbiNextgenEis\Services;

use InvalidArgumentException;

class BeneficiaryServices
{
    /**
     * Generated beneficiary transaction list.
     */
    private array $list = [];

    /**
     * SBI configuration.
     */
    private string $sourceId;
    private string $corporateCode;
    private string $corporateProductCode;
    private string $currency;

    /**
     * Reference generator service.
     */
    protected ReferenceGenerateService $referenceService;

    /**
     * Initialize beneficiary service.
     */
    public function __construct(
        ReferenceGenerateService $referenceService
    ) {
        $config = config('sbi-nextgen-eis', []);

        $this->sourceId = $config['source_id'] ?? '';
        $this->corporateCode = $config['corporate_code'] ?? '';
        $this->corporateProductCode = $config['corporate_product_code'] ?? '';
        $this->currency = $config['currency'] ?? '';

        $this->referenceService = $referenceService;
    }

    /**
     * Generate beneficiary payment transaction details.
     *
     * @throws InvalidArgumentException
     */
    public function manage(array $beneficiaries): array
    {
        if (empty($beneficiaries)) {
            throw new InvalidArgumentException(
                'Beneficiary list cannot be empty.'
            );
        }

        $this->list = [];

        foreach ($beneficiaries as $index => $beneficiary) {

            $beneficiary = (object) $beneficiary;

            $currency = $beneficiary->payableCurrency ?? $this->currency;

            // Required field validation
            $requiredFields = [
                'paymentMethodName' => $beneficiary->paymentMethodName ?? null,
                'paymentAmount' => $beneficiary->paymentAmount ?? null,
                'payableCurrency' => $currency,
                'beneAccNo' => $beneficiary->beneAccNo ?? null,
                'beneName' => $beneficiary->beneName ?? null,
                'paymentInstruction1' => $beneficiary->paymentInstruction1 ?? null,
                'bicCode' => $beneficiary->bicCode ?? null,
                'beneAddress1' => $beneficiary->beneAddress1 ?? null,
                'debitAccountNumber' => $beneficiary->debitAccountNumber ?? null,
            ];

            foreach ($requiredFields as $field => $value) {
                if ($value === null || trim((string) $value) === '') {
                    throw new InvalidArgumentException(
                        "Beneficiary List No. " . ($index + 1) . ": {$field} is required."
                    );
                }
            }

            $transactionDetails = [

                'paymentMethodName' => $beneficiary->paymentMethodName,
                'paymentAmount' => $beneficiary->paymentAmount,
                'payableCurrency' => $currency,
                'beneAccNo' => $beneficiary->beneAccNo,
                'beneName' => $beneficiary->beneName,
                'paymentInstruction1' => $beneficiary->paymentInstruction1,
                'bicCode' => $beneficiary->bicCode,
                'beneAddress1' => $beneficiary->beneAddress1,
                'debitAccountNumber' => $beneficiary->debitAccountNumber,

                'corporateRefNo' => $this->generate(),

                'executionDate' => $beneficiary->executionDate ?? null,
                'beneCode' => $beneficiary->beneCode ?? null,
                'remarks' => $beneficiary->remarks ?? null,

                'paymentInstruction2' => $beneficiary->paymentInstruction2 ?? null,
                'paymentInstruction3' => $beneficiary->paymentInstruction3 ?? null,
                'paymentInstruction4' => $beneficiary->paymentInstruction4 ?? null,

                'bankSortCode' => $beneficiary->bankSortCode ?? null,
                'intermediaryBankBICCode' => $beneficiary->intermediaryBankBICCode ?? null,
                'dealNumber' => $beneficiary->dealNumber ?? null,

                'beneAddress2' => $beneficiary->beneAddress2 ?? null,
                'beneAddress3' => $beneficiary->beneAddress3 ?? null,

                'remittanceCode' => $beneficiary->remittanceCode ?? null,
                'chargeBournedBy' => $beneficiary->chargeBournedBy ?? null,
            ];

            $transactionDetails = array_filter(
                $transactionDetails,
                fn ($value) => $value !== null && $value !== ''
            );

            $this->list[] = (object) $transactionDetails;
        }

        return $this->list;
    }

    /**
     * Get generated beneficiary transaction details.
     */
    public function getList(): array
    {
        return $this->list;
    }

    /**
     * Generate unique corporate reference number.
     */
    protected function generate(): string
    {
        return $this->referenceService->generate($this->sourceId);
    }

    /**
     * Customize debug output.
     */
    public function __debugInfo(): array
    {
        return [
            'beneficiary_count' => count($this->list),
            'list' => $this->list,
        ];
    }
}
