<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Rules;

use SamuelStidham\Validator\Contracts\Rule;
use SamuelStidham\Validator\ValidationError;

/**
 * Checks if a value is present and not empty.
 * @package SamuelStidham\Validator\Rules
 */
final class Required implements Rule
{
    public function validate(string $field, $value): ?ValidationError
    {
        $ok = !($value === null || $value === '' || (is_array($value) && count($value) === 0));
        return $ok ? null : new ValidationError($field, 'is required');
    }
}
