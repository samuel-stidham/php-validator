<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Rules;

use SamuelStidham\Validator\Contracts\Rule;
use SamuelStidham\Validator\ValidationError;

/**
 * Checks if a numeric value meets a specified minimum.
 * @package SamuelStidham\Validator\Rules
 */
final class Min implements Rule
{
    public function __construct(private int|float $min)
    {
    }

    public function validate(string $field, $value): ?ValidationError
    {
        if ($value === null || $value === '') {
            return null;
        }
        $num = is_numeric($value) ? (float)$value : null;
        return ($num !== null && $num >= $this->min) ? null
             : new ValidationError($field, "must be at least {$this->min}");
    }
}
