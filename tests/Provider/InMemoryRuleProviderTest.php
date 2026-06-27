<?php

declare(strict_types=1);

namespace App\Validation\Tests\Provider;

use App\Validation\Provider\InMemoryRuleProvider;
use App\Validation\Rule\MaxDocumentSizeRule;
use App\Validation\Rule\ProhibitedWordsRule;
use PHPUnit\Framework\TestCase;

final class InMemoryRuleProviderTest extends TestCase
{
    public function test_returns_configured_rules_for_known_tenant(): void
    {
        $rule = new MaxDocumentSizeRule(10);
        $provider = new InMemoryRuleProvider(['tenant-a' => [$rule]]);

        self::assertSame([$rule], $provider->rulesFor('tenant-a'));
    }

    public function test_returns_empty_for_unknown_tenant(): void
    {
        $provider = new InMemoryRuleProvider(['tenant-a' => [new MaxDocumentSizeRule(10)]]);

        self::assertSame([], $provider->rulesFor('tenant-unknown'));
    }

    public function test_preserves_rule_order(): void
    {
        $first = new MaxDocumentSizeRule(10);
        $second = new ProhibitedWordsRule(['x']);
        $provider = new InMemoryRuleProvider(['t' => [$first, $second]]);

        self::assertSame([$first, $second], $provider->rulesFor('t'));
    }

    public function test_rejects_non_rule_entries_at_construction(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new InMemoryRuleProvider(['t' => ['not-a-rule']]);
    }
}
