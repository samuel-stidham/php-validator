<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Rules;

use SamuelStidham\Validator\Contracts\Rule;
use SamuelStidham\Validator\ValidationError;

/**
 * Checks if a value is in a predefined array of allowed values.
 * @package SamuelStidham\Validator\Rules
 */
final class InArray implements Rule
{
    /** @var array<int|string, int|string> */
    public function __construct(private array $set)
    {
    }

    public function validate(string $field, $value): ?ValidationError
    {
        if ($value === null) {
            return null;
        }
        return in_array($value, $this->set, true)
            ? null
            : new ValidationError($field, 'is not an allowed value');
    }
}
