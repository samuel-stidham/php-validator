<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Contracts;

use SamuelStidham\Validator\ValidationError;

interface Rule
{
    /**
     * Return null if valid, or a ValidationError on failure.
     *
     * @param mixed $value
     */
    public function validate(string $field, $value): ?ValidationError;
}
