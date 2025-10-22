<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Tests;

use PHPUnit\Framework\TestCase;
use SamuelStidham\Validator\Rule;
use SamuelStidham\Validator\Validator;

final class ValidatorTest extends TestCase
{
    public function testRequiredStringMinLengthEmailPasses(): void
    {
        $v = new Validator();
        $data = ['email' => 'sam@example.com'];
        $rules = [
            'email' => array_merge(
                Rule::required(),
                Rule::string(),
                Rule::minLength(5),
                Rule::email()
            ),
        ];

        $res = $v->validate($data, $rules);

        $this->assertTrue($res->passes());
        $this->assertSame([], $res->errors());
    }

    public function testRequiredStringMinLengthEmailFails(): void
    {
        $v = new Validator();
        $data = ['email' => 'x@x'];
        $rules = [
            'email' => array_merge(
                Rule::required(),
                Rule::string(),
                Rule::minLength(5),
                Rule::email()
            ),
        ];

        $res = $v->validate($data, $rules);

        $this->assertFalse($res->passes());
        $this->assertArrayHasKey('email', $res->errors());
        $this->assertGreaterThanOrEqual(1, count($res->errorsFor('email')));
    }
}
