<?php

declare(strict_types=1);

namespace App\Validation\Tests;

use App\Validation\ValidationError;
use PHPUnit\Framework\TestCase;

final class ValidationErrorTest extends TestCase
{
    public function test_exposes_rule_name_and_message(): void
    {
        $error = new ValidationError('SomeRule', 'something failed');

        self::assertSame('SomeRule', $error->ruleName);
        self::assertSame('something failed', $error->message);
    }

    public function test_string_cast_returns_message(): void
    {
        $error = new ValidationError('SomeRule', 'something failed');

        self::assertSame('something failed', (string) $error);
    }
}
