<?php

declare(strict_types=1);

namespace SamuelStidham\Validator;

/**
 * Represents a validation error for a specific field.
 * @package SamuelStidham\Validator
 */
final class ValidationError
{
    public function __construct(
        public readonly string $field,
        public readonly string $message
    ) {
    }
}
