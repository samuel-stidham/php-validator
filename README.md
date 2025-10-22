# PHP Validator

Minimal, chainable **data validation** library for PHP. PSR-4 autoloaded, fully unit tested, easy to extend.

## Project Structure

```bash
tree -I vendor/ -I reports/
.
├── bin
│   └── app.php
├── composer.json
├── composer.lock
├── phpunit.xml
├── README.md
├── src
│   ├── Contracts
│   │   └── Rule.php
│   ├── Rule.php
│   ├── Rules
│   │   ├── Email.php
│   │   ├── InArray.php
│   │   ├── MaxLength.php
│   │   ├── Max.php
│   │   ├── MinLength.php
│   │   ├── Min.php
│   │   ├── NumericRule.php
│   │   ├── Regex.php
│   │   ├── Required.php
│   │   ├── StringRule.php
│   │   └── Url.php
│   ├── ValidationError.php
│   ├── ValidationResult.php
│   └── Validator.php
└── tests
    ├── RulesTest.php
    └── ValidatorTest.php

6 directories, 23 files
```

## Install

```bash
composer install
```

## Usage

```php
use SamuelStidham\Validator\{Validator, Rule};

$v = new Validator();
$data = ['email' => 'sam@example.com', 'age' => 29];

$rules = [
  'email' => array_merge(Rule::required(), Rule::string(), Rule::minLength(5), Rule::email()),
  'age'   => array_merge(Rule::required(), Rule::numeric(), Rule::min(18), Rule::max(65)),
];

$result = $v->validate($data, $rules);
if ($result->passes()) {
    // OK
} else {
    var_dump($result->errors());
}
```

## Test

```bash
composer test
```

## Extending

Create a class implementing `Contracts\Rule` and return `ValidationError` on failure.

## CLI Demo (`bin/app.php`)

```bash
php bin/app.php demo
```

This runs a complete demo using built-in sample data for multiple rule sets, showing which fields pass and which fail — ideal for quickly verifying rule logic.

You can also validate an external JSON file:

```bash
php bin/app.php validate data.json
```

### Example `data.json`:

```json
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
```

### Output Example

```bash
=== All Rules — ALL PASS :: PASS ===

=== All Rules — FAIL EMAIL/URL/SLUG/ROLE/MIN/MAX/MINLEN :: FAIL ===
 - name: The name must be at least 2 characters.
 - email: Invalid email address.
 - site: Invalid URL.
 - role: Must be one of: admin, user, guest.
 - score: Must be at least 10.
 - tagline: The tagline must be at least 2 characters.
```

## Running Tests

```bash
composer test
```

Generates coverage reports under `/reports/coverage`.
