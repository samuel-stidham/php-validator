<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Rules;

use SamuelStidham\Validator\Contracts\Rule;
use SamuelStidham\Validator\ValidationError;

/**
 * Validates email addresses.
 * @package SamuelStidham\Validator\Rules
 */
final class Email implements Rule
{
    /**
     * @param string $field
     * @param mixed $value
     * @return null|ValidationError
     */
    public function validate(string $field, $value): ?ValidationError
    {
        if ($value === null || $value === '') {
            return null;
        }
        return filter_var($value, FILTER_VALIDATE_EMAIL)
            ? null
            : new ValidationError($field, 'must be a valid email');
    }
}
