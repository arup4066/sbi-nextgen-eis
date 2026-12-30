<?php

namespace Arup\SbiNextgenEis\Services;

use Carbon\Carbon;

/**
 * Class ReferenceGenerateService
 *
 * Generates unique reference identifiers for SBI NextGen EIS transactions.
 *
 * Responsibilities:
 * - Generate SBI transaction reference numbers.
 * - Include source identifier in the reference.
 * - Append two-digit year.
 * - Append three-digit Julian day.
 * - Include current time with milliseconds.
 * - Append a three-digit random sequence.
 *
 * Reference Format:
 * SBI + Source ID + YY + Julian Day + HHMMSSmmm + Sequence
 *
 * @package Arup\SbiNextgenEis\Services
 */
class ReferenceGenerateService
{
    /**
     * Generate a unique SBI reference identifier.
     *
     * Reference components:
     * - SBI: Fixed SBI prefix.
     * - Source ID: Corporate application source identifier.
     * - Year: Last two digits of the current year.
     * - Julian Day: Three-digit day of the year.
     * - Time: Hours, minutes, seconds and milliseconds.
     * - Sequence: Three-digit random number.
     *
     * @param string $sourceId
     *
     * @return string Generated SBI reference number.
     */
    public function generate(string $sourceId): string
    {
        $now = Carbon::now();

        $year = $now->format('y');

        $julianDay = str_pad(
            $now->dayOfYear,
            3,
            '0',
            STR_PAD_LEFT
        );

        $time = $now->format('Hisv');

        $sequence = str_pad(
            rand(1, 999),
            3,
            '0',
            STR_PAD_LEFT
        );

        return "SBI{$sourceId}{$year}{$julianDay}{$time}{$sequence}";
    }
}
