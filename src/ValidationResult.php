<?php

declare(strict_types=1);

namespace SamuelStidham\Validator;

/**
 * Represents the result of a validation process.
 * @package SamuelStidham\Validator
 */
final class ValidationResult
{
    /** @var array<string, string[]> */
    private array $errors = [];

    public function add(ValidationError $e): void
    {
        $this->errors[$e->field][] = $e->message;
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    /** @return array<string, string[]> */
    public function errors(): array
    {
        return $this->errors;
    }

    /** @return string[] */
    public function errorsFor(string $field): array
    {
        return $this->errors[$field] ?? [];
    }
}
