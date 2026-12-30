
<?php

/**
 * SBI NextGen EIS Class Alias
 *
 * Registers a global class alias for the package's SbiNextgen class.
 *
 * This allows Laravel applications to access the SBI NextGen EIS
 * functionality using the short class name `SbiNextgen` without
 * importing the full namespace.
 *
 * Usage:
 * SbiNextgen::generateBeneficiaryDetails($beneficiaries);
 *
 * @package Arup\SbiNextgenEis
 */

if (!class_exists('SbiNextgen', false)) {

    class_alias(
        \Arup\SbiNextgenEis\SbiNextgen::class,
        'SbiNextgen'
    );
}
