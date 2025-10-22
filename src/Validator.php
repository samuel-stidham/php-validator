<?php

declare(strict_types=1);

namespace SamuelStidham\Validator;

use SamuelStidham\Validator\Contracts\Rule as RuleContract;

/**
 * Main validator class that applies rules to data.
 * @package SamuelStidham\Validator
 */
final class Validator
{
    /**
     * @param array<string, RuleContract[]> $rules
     * @param array<string, mixed>          $data
     */
    public function validate(array $data, array $rules): ValidationResult
    {
        $result = new ValidationResult();

        foreach ($rules as $field => $fieldRules) {
            $present = array_key_exists($field, $data);
            $value   = $data[$field] ?? null;

            foreach ($fieldRules as $rule) {
                $error = $rule->validate($field, $value);
                if ($error !== null) {
                    $result->add($error);
                }
            }
        }

        return $result;
    }
}
