<?php

namespace Arup\SbiNextgenEis;

use Arup\SbiNextgenEis\Helpers\SbiConfigValidation;
use Arup\SbiNextgenEis\Helpers\SbiNextgenHelper;

/**
 * Class SbiNextgen
 *
 * Main entry point for SBI NextGen EIS package.
 *
 * Provides a simplified interface to access SBI NextGen EIS
 * functionality through static and dynamic method calls.
 *
 * Responsibilities:
 * - Validate SBI configuration before initialization.
 * - Initialize the main SBI helper service.
 * - Handle static method calls dynamically.
 * - Forward method calls to the helper service.
 *
 * Usage:
 * SbiNextgen::generateBeneficiaryDetails($beneficiaries);
 *
 * @package Arup\SbiNextgenEis
 */
class SbiNextgen
{
    /**
     * Main SBI NextGen helper service instance.
     *
     * @var SbiNextgenHelper
     */
    protected SbiNextgenHelper $service;


    /*
    |--------------------------------------------------------------------------
    | Constructor
    |--------------------------------------------------------------------------
    */

    /**
     * Initialize SBI NextGen EIS package.
     *
     * Validates the required SBI configuration and
     * initializes the main helper service.
     *
     * @param SbiConfigValidation $sbiConfigValidation
     */
    public function __construct(
        SbiConfigValidation $sbiConfigValidation
    ) {
        // First run validation
        $sbiConfigValidation->validate();

        // Initialize helper
        $this->service = app(SbiNextgenHelper::class);
    }


    /*
    |--------------------------------------------------------------------------
    | Static Method Handling
    |--------------------------------------------------------------------------
    */

    /**
     * Handle static method calls dynamically.
     *
     * Resolves the SbiNextgen class through Laravel's
     * service container and forwards the method call.
     *
     * @param string $method
     * @param array $arguments
     *
     * @return mixed
     */
    public static function __callStatic(
        string $method,
        array $arguments
    ) {
        return app(self::class)->{$method}(...$arguments);
    }


    /*
    |--------------------------------------------------------------------------
    | Dynamic Method Handling
    |--------------------------------------------------------------------------
    */

    /**
     * Forward dynamic method calls to the helper service.
     *
     * @param string $method
     * @param array $arguments
     *
     * @return mixed
     */
    public function __call(
        string $method,
        array $arguments
    ) {
        return $this->service->{$method}(...$arguments);
    }
}
