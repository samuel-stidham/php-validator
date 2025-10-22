<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Rules;

use SamuelStidham\Validator\Contracts\Rule;
use SamuelStidham\Validator\ValidationError;

/**
 * Checks if a string's length does not exceed a specified maximum.
 * @package SamuelStidham\Validator\Rules
 */
final class MaxLength implements Rule
{
    public function __construct(private int $max)
    {
    }

    public function validate(string $field, $value): ?ValidationError
    {
        if ($value === null || $value === '') {
            return null;
        }
        return (is_string($value) && mb_strlen($value) <= $this->max)
            ? null
            : new ValidationError($field, "length must be ≤ {$this->max}");
    }
}
