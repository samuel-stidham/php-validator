<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Rules;

use SamuelStidham\Validator\Contracts\Rule;
use SamuelStidham\Validator\ValidationError;

/**
 * Checks if a string matches a specified regular expression pattern.
 * @package SamuelStidham\Validator\Rules
 */
final class Regex implements Rule
{
    public function __construct(private string $pattern)
    {
    }

    public function validate(string $field, $value): ?ValidationError
    {
        if ($value === null || $value === '') {
            return null;
        }
        return (is_string($value) && preg_match($this->pattern, $value) === 1)
            ? null
            : new ValidationError($field, 'does not match required pattern');
    }
}
