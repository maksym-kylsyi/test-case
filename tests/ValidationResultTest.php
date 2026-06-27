<?php

declare(strict_types=1);

namespace App\Validation\Tests;

use App\Validation\ValidationError;
use App\Validation\ValidationResult;
use PHPUnit\Framework\TestCase;

final class ValidationResultTest extends TestCase
{
    public function test_empty_errors_means_valid(): void
    {
        $result = new ValidationResult([]);

        self::assertTrue($result->isValid());
        self::assertSame([], $result->errors());
        self::assertSame([], $result->messages());
    }

    public function test_any_error_makes_result_invalid(): void
    {
        $error = new ValidationError('R', 'broken');
        $result = new ValidationResult([$error]);

        self::assertFalse($result->isValid());
        self::assertSame([$error], $result->errors());
    }

    public function test_messages_returns_string_list_in_order(): void
    {
        $result = new ValidationResult([
            new ValidationError('R1', 'first'),
            new ValidationError('R2', 'second'),
        ]);

        self::assertSame(['first', 'second'], $result->messages());
    }

    public function test_rejects_non_error_entries(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new ValidationResult(['not-an-error']);
    }
}
