<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Rules;

use SamuelStidham\Validator\Contracts\Rule;
use SamuelStidham\Validator\ValidationError;

/**
 * Checks if a value is a valid URL.
 * @package SamuelStidham\Validator\Rules
 */
final class Url implements Rule
{
    public function validate(string $field, $value): ?ValidationError
    {
        if ($value === null || $value === '') {
            return null;
        }
        return filter_var($value, FILTER_VALIDATE_URL)
            ? null
            : new ValidationError($field, 'must be a valid URL');
    }
}
