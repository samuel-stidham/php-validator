<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Rules;

use SamuelStidham\Validator\Contracts\Rule;
use SamuelStidham\Validator\ValidationError;

/**
 * Checks if a value is numeric.
 * @package SamuelStidham\Validator\Rules
 */
final class NumericRule implements Rule
{
    public function validate(string $field, $value): ?ValidationError
    {
        if ($value === null || $value === '') {
            return null;
        }
        return is_int($value) || is_float($value) || (is_string($value) && is_numeric($value))
            ? null
            : new ValidationError($field, 'must be numeric');
    }
}
