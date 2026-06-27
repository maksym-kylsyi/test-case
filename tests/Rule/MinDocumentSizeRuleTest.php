<?php

declare(strict_types=1);

namespace App\Validation\Tests\Rule;

use App\Validation\Document;
use App\Validation\Rule\MinDocumentSizeRule;
use PHPUnit\Framework\TestCase;

final class MinDocumentSizeRuleTest extends TestCase
{
    public function test_passes_when_content_meets_minimum(): void
    {
        $rule = new MinDocumentSizeRule(5);

        self::assertSame([], $rule->validate(new Document(id: 'd', tenantId: 't', content: 'hello')));
    }

    public function test_fails_when_content_below_minimum(): void
    {
        $rule = new MinDocumentSizeRule(10);
        $errors = $rule->validate(new Document(id: 'd', tenantId: 't', content: 'hi'));

        self::assertCount(1, $errors);
        self::assertSame(MinDocumentSizeRule::class, $errors[0]->ruleName);
        self::assertStringContainsString('below minimum', $errors[0]->message);
    }

    public function test_zero_minimum_always_passes(): void
    {
        $rule = new MinDocumentSizeRule(0);

        self::assertSame([], $rule->validate(new Document(id: 'd', tenantId: 't', content: '')));
    }

    public function test_rejects_negative_minimum_at_construction(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new MinDocumentSizeRule(-1);
    }
}
