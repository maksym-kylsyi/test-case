<?php

declare(strict_types=1);

namespace App\Validation\Tests\Rule;

use App\Validation\Document;
use App\Validation\Rule\MaxDocumentSizeRule;
use PHPUnit\Framework\TestCase;

final class MaxDocumentSizeRuleTest extends TestCase
{
    public function test_passes_when_content_below_limit(): void
    {
        $rule = new MaxDocumentSizeRule(10);

        self::assertSame([], $rule->validate(new Document(id: 'd', tenantId: 't', content: 'hello')));
    }

    public function test_passes_at_exact_limit(): void
    {
        $rule = new MaxDocumentSizeRule(5);

        self::assertSame([], $rule->validate(new Document(id: 'd', tenantId: 't', content: 'hello')));
    }

    public function test_fails_when_content_exceeds_limit(): void
    {
        $rule = new MaxDocumentSizeRule(4);
        $errors = $rule->validate(new Document(id: 'd', tenantId: 't', content: 'hello'));

        self::assertCount(1, $errors);
        self::assertSame(MaxDocumentSizeRule::class, $errors[0]->ruleName);
        self::assertStringContainsString('5 bytes', $errors[0]->message);
        self::assertStringContainsString('maximum of 4 bytes', $errors[0]->message);
    }

    public function test_measures_bytes_not_characters(): void
    {
        // 'é' is one character but two bytes in UTF-8. A 2-byte limit must pass it.
        $passing = new MaxDocumentSizeRule(2);
        self::assertSame([], $passing->validate(new Document(id: 'd', tenantId: 't', content: 'é')));

        // A 1-byte limit must reject it because byte length is 2.
        $failing = new MaxDocumentSizeRule(1);
        $errors = $failing->validate(new Document(id: 'd', tenantId: 't', content: 'é'));
        self::assertCount(1, $errors);
        self::assertStringContainsString('2 bytes', $errors[0]->message);
    }

    public function test_passes_on_empty_content_with_zero_limit(): void
    {
        $rule = new MaxDocumentSizeRule(0);

        self::assertSame([], $rule->validate(new Document(id: 'd', tenantId: 't', content: '')));
    }

    public function test_rejects_negative_limit_at_construction(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new MaxDocumentSizeRule(-1);
    }
}
