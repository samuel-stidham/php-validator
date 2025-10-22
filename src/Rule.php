<?php

declare(strict_types=1);

namespace SamuelStidham\Validator;

use SamuelStidham\Validator\Contracts\Rule as RuleContract;
use SamuelStidham\Validator\Rules\{
    Email,
    InArray,
    Max,
    MaxLength,
    Min,
    MinLength,
    NumericRule,
    Regex,
    Required,
    StringRule,
    Url
};

/**
 * Provides static methods to create validation rules.
 * @package SamuelStidham\Validator
 */
final class Rule
{
    /** @return RuleContract[] */
    public static function required(): array
    {
        return [new Required()];
    }

    /** @return RuleContract[] */
    public static function string(): array
    {
        return [new StringRule()];
    }

    /** @return RuleContract[] */
    public static function email(): array
    {
        return [new Email()];
    }

    /** @return RuleContract[] */
    public static function url(): array
    {
        return [new Url()];
    }

    /** @return RuleContract[] */
    public static function numeric(): array
    {
        return [new NumericRule()];
    }

    /** @return RuleContract[] */
    public static function min(int|float $n): array
    {
        return [new Min($n)];
    }

    /** @return RuleContract[] */
    public static function max(int|float $n): array
    {
        return [new Max($n)];
    }

    /** @return RuleContract[] */
    public static function minLength(int $n): array
    {
        return [new MinLength($n)];
    }

    /** @return RuleContract[] */
    public static function maxLength(int $n): array
    {
        return [new MaxLength($n)];
    }

    /** @param array<int|string, int|string> $set
     *  @return RuleContract[] */
    public static function in(array $set): array
    {
        return [new InArray($set)];
    }

    /** @return RuleContract[] */
    public static function regex(string $pattern): array
    {
        return [new Regex($pattern)];
    }
}
