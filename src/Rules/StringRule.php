<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Rules;

use SamuelStidham\Validator\Contracts\Rule;
use SamuelStidham\Validator\ValidationError;

/**
 * Checks if a value is a string.
 * @package SamuelStidham\Validator\Rules
 */
final class StringRule implements Rule
{
    public function validate(string $field, $value): ?ValidationError
    {
        if ($value === null) {
            return null;
        }
        return is_string($value) ? null : new ValidationError($field, 'must be a string');
    }
}
