#!/usr/bin/env php
<?php

declare(strict_types=1);

use SamuelStidham\Validator\{Rule, Validator};

require __DIR__ . '/../vendor/autoload.php';

$cmd = $argv[1] ?? 'help';
$path = $argv[2] ?? null;

switch ($cmd) {
    case 'demo':
        runDemo();
        exit(0);

    case 'validate':
        if (!$path || !is_file($path)) {
            fwrite(STDERR, "Usage: php bin/app.php validate <data.json>\n");
            exit(1);
        }
        $json = file_get_contents($path);
        $data = json_decode($json, true);
        if (!is_array($data)) {
            fwrite(STDERR, "Invalid JSON file.\n");
            exit(1);
        }
        [$rules, $label] = allRules();
        $v = new Validator();
        $res = $v->validate($data, $rules);
        printResult($label . " (file: $path)", $res->passes(), $res->errors());
        exit($res->passes() ? 0 : 2);

    default:
        echo <<<TXT
Validator CLI

Usage:
  php bin/app.php demo                    # Run a showcase that exercises all rules
  php bin/app.php validate data.json      # Validate JSON object using the full rule set

JSON format example for 'validate':
{
  "name": "Sam",
  "email": "sam@example.com",
  "site": "https://example.com",
  "age": 29,
  "slug": "hello-world",
  "role": "admin",
  "score": 88,
  "tagline": "über cool"
}

TXT;
        exit(0);
}

function runDemo(): void
{
    [$rules, $label] = allRules();
    $v = new Validator();

    $cases = [
        'ALL PASS' => [
            'name' => 'Sam',
            'email' => 'sam@example.com',
            'site' => 'https://example.com',
            'age' => 29,
            'slug' => 'hello-world-123',
            'role' => 'admin',
            'score' => 88,
            'tagline' => 'über',
        ],
        'FAIL EMAIL/URL/SLUG/ROLE/MIN/MAX/MINLEN' => [
            'name' => 'S',
            'email' => 'nope',
            'site' => 'not-a-url',
            'age' => 'abc',
            'slug' => 'Hello World!',
            'role' => 'root',
            'score' => 5,
            'tagline' => 'x',
        ],
        'EDGE: boundaries' => [
            'name' => 'Jo',
            'email' => 'a@b.co',
            'site' => 'https://e.co',
            'age' => 18,
            'slug' => 'ok-1-2',
            'role' => 'user',
            'score' => 100,
            'tagline' => '😀😀',
        ],
    ];

    foreach ($cases as $name => $data) {
        $res = $v->validate($data, $rules);
        printResult("$label — $name", $res->passes(), $res->errors());
    }
}

/**
 * Full ruleset exercising all rules.
 * @return array{0: array<string, array>, 1: string}
 */
function allRules(): array
{
    $rules = [
        'name'    => array_merge(Rule::required(), Rule::string(), Rule::minLength(2), Rule::maxLength(50)),
        'email'   => array_merge(Rule::required(), Rule::string(), Rule::minLength(5), Rule::email()),
        'site'    => Rule::url(),
        'age'     => array_merge(Rule::required(), Rule::numeric(), Rule::min(18), Rule::max(65)),
        'slug'    => Rule::regex('/^[a-z0-9-]+$/'),
        'role'    => array_merge(Rule::required(), Rule::in(['admin','user','guest'])),
        'score'   => array_merge(Rule::numeric(), Rule::min(10), Rule::max(100)),
        'tagline' => array_merge(Rule::string(), Rule::minLength(2), Rule::maxLength(140)),
    ];
    return [$rules, 'All Rules'];
}

/**
 * Pretty print a validation result.
 * @param array<string, string[]> $errors
 */
function printResult(string $title, bool $ok, array $errors): void
{
    $status = $ok ? 'PASS' : 'FAIL';
    echo "=== {$title} :: {$status} ===\n";
    if (!$ok) {
        foreach ($errors as $field => $msgs) {
            foreach ($msgs as $m) {
                echo " - {$field}: {$m}\n";
            }
        }
    }
    echo "\n";
}
