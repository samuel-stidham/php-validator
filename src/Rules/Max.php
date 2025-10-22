<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Rules;

use SamuelStidham\Validator\Contracts\Rule;
use SamuelStidham\Validator\ValidationError;

/**
 * Checks if a numeric value does not exceed a specified maximum.
 * @package SamuelStidham\Validator\Rules
 */
final class Max implements Rule
{
    public function __construct(private int|float $max)
    {
    }

    public function validate(string $field, $value): ?ValidationError
    {
        if ($value === null || $value === '') {
            return null;
        }
        $num = is_numeric($value) ? (float)$value : null;
        return ($num !== null && $num <= $this->max) ? null
             : new ValidationError($field, "must be at most {$this->max}");
    }
}
