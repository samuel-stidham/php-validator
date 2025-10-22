<?php

declare(strict_types=1);

namespace SamuelStidham\Validator\Tests;

use PHPUnit\Framework\TestCase;
use SamuelStidham\Validator\Rule;
use SamuelStidham\Validator\Validator;

final class RulesTest extends TestCase
{
    public function testRequired(): void
    {
        $v = new Validator();
        $rules = ['name' => Rule::required()];

        $pass = $v->validate(['name' => 'sam'], $rules);
        $fail1 = $v->validate(['name' => ''], $rules);
        $fail2 = $v->validate(['name' => []], $rules);
        $fail3 = $v->validate([], $rules);

        $this->assertTrue($pass->passes());
        $this->assertFalse($fail1->passes());
        $this->assertFalse($fail2->passes());
        $this->assertFalse($fail3->passes());

        $zero = $v->validate(['name' => '0'], $rules);
        $this->assertTrue($zero->passes());
    }

    public function testStringRule(): void
    {
        $v = new Validator();
        $rules = ['s' => Rule::string()];

        $pass1 = $v->validate(['s' => 'hello'], $rules);
        $pass2 = $v->validate(['s' => null], $rules);
        $fail = $v->validate(['s' => 123], $rules);

        $this->assertTrue($pass1->passes());
        $this->assertTrue($pass2->passes());
        $this->assertFalse($fail->passes());
    }

    public function testEmail(): void
    {
        $v = new Validator();
        $rules = ['email' => Rule::email()];

        $ok = $v->validate(['email' => 'sam@example.com'], $rules);
        $empty = $v->validate(['email' => ''], $rules);
        $bad = $v->validate(['email' => 'not-an-email'], $rules);

        $this->assertTrue($ok->passes());
        $this->assertTrue($empty->passes());
        $this->assertFalse($bad->passes());
    }

    public function testUrl(): void
    {
        $v = new Validator();
        $rules = ['site' => Rule::url()];

        $ok = $v->validate(['site' => 'https://example.com/x?y=1'], $rules);
        $empty = $v->validate(['site' => ''], $rules);
        $bad = $v->validate(['site' => 'not-a-url'], $rules);

        $this->assertTrue($ok->passes());
        $this->assertTrue($empty->passes());
        $this->assertFalse($bad->passes());
    }

    public function testNumericRule(): void
    {
        $v = new Validator();
        $rules = ['n' => Rule::numeric()];

        $ok1 = $v->validate(['n' => 10], $rules);
        $ok2 = $v->validate(['n' => 10.5], $rules);
        $ok3 = $v->validate(['n' => '42'], $rules);
        $bad1 = $v->validate(['n' => '12a'], $rules);
        $bad2 = $v->validate(['n' => 'abc'], $rules);

        $this->assertTrue($ok1->passes());
        $this->assertTrue($ok2->passes());
        $this->assertTrue($ok3->passes());
        $this->assertFalse($bad1->passes());
        $this->assertFalse($bad2->passes());
    }

    public function testMinAndMaxNumericBoundaries(): void
    {
        $v = new Validator();
        $rules = [
            'age' => array_merge(Rule::required(), Rule::numeric(), Rule::min(18), Rule::max(65)),
        ];

        $ok_edge_low  = $v->validate(['age' => 18], $rules);
        $ok_mid       = $v->validate(['age' => 40], $rules);
        $ok_edge_high = $v->validate(['age' => 65], $rules);
        $low_fail     = $v->validate(['age' => 17.9], $rules);
        $high_fail    = $v->validate(['age' => 65.1], $rules);

        $this->assertTrue($ok_edge_low->passes());
        $this->assertTrue($ok_mid->passes());
        $this->assertTrue($ok_edge_high->passes());
        $this->assertFalse($low_fail->passes());
        $this->assertFalse($high_fail->passes());
    }

    public function testMinLengthAndMaxLengthWithMultibyte(): void
    {
        $v = new Validator();
        $rules = [
            's' => array_merge(Rule::string(), Rule::minLength(2), Rule::maxLength(4)),
        ];

        $ok_ascii_edge_low  = $v->validate(['s' => 'hi'], $rules);
        $ok_ascii_mid       = $v->validate(['s' => 'hey'], $rules);
        $ok_ascii_edge_high = $v->validate(['s' => 'heyy'], $rules);
        $short_fail         = $v->validate(['s' => 'h'], $rules);
        $long_fail          = $v->validate(['s' => 'heyyy'], $rules);

        $this->assertTrue($ok_ascii_edge_low->passes());
        $this->assertTrue($ok_ascii_mid->passes());
        $this->assertTrue($ok_ascii_edge_high->passes());
        $this->assertFalse($short_fail->passes());
        $this->assertFalse($long_fail->passes());

        $ok_mb = $v->validate(['s' => 'über'], $rules);
        $this->assertTrue($ok_mb->passes());

        $emoji_one_char = $v->validate(['s' => '😀'], $rules);
        $this->assertFalse($emoji_one_char->passes());
    }

    public function testInArrayStrict(): void
    {
        $v = new Validator();
        $rules = ['role' => array_merge(Rule::required(), Rule::in(['admin', 'user', 'guest']))];

        $ok  = $v->validate(['role' => 'admin'], $rules);
        $bad = $v->validate(['role' => 'root'], $rules);

        $this->assertTrue($ok->passes());
        $this->assertFalse($bad->passes());

        $bad_type = $v->validate(['role' => 0], $rules);
        $this->assertFalse($bad_type->passes());
    }

    public function testRegex(): void
    {
        $v = new Validator();
        $rules = ['slug' => Rule::regex('/^[a-z0-9-]+$/')];

        $ok  = $v->validate(['slug' => 'hello-world-123'], $rules);
        $bad = $v->validate(['slug' => 'Hello World!'], $rules);

        $this->assertTrue($ok->passes());
        $this->assertFalse($bad->passes());
    }
}
