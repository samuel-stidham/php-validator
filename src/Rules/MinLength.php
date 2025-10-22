<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Rules;

use SamuelStidham\Validator\Contracts\Rule;
use SamuelStidham\Validator\ValidationError;

/**
 * Checks if a string's length meets a specified minimum.
 * @package SamuelStidham\Validator\Rules
 */
final class MinLength implements Rule
{
    public function __construct(private int $min)
    {
    }

    public function validate(string $field, $value): ?ValidationError
    {
        if ($value === null || $value === '') {
            return null;
        }
        return (is_string($value) && mb_strlen($value) >= $this->min)
            ? null
            : new ValidationError($field, "length must be ≥ {$this->min}");
    }
}
