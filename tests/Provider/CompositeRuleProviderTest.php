<?php

declare(strict_types=1);

namespace App\Validation\Tests\Provider;

use App\Validation\Provider\CompositeRuleProvider;
use App\Validation\Provider\InMemoryRuleProvider;
use App\Validation\Rule\MaxDocumentSizeRule;
use App\Validation\Rule\ProhibitedWordsRule;
use App\Validation\Rule\RequiredMetadataRule;
use PHPUnit\Framework\TestCase;

final class CompositeRuleProviderTest extends TestCase
{
    public function test_returns_empty_when_no_providers(): void
    {
        $provider = new CompositeRuleProvider();

        self::assertSame([], $provider->rulesFor('any-tenant'));
    }

    public function test_returns_empty_when_no_inner_provider_has_rules(): void
    {
        $provider = new CompositeRuleProvider(
            new InMemoryRuleProvider(['t' => []]),
            new InMemoryRuleProvider([]),
        );

        self::assertSame([], $provider->rulesFor('t'));
    }

    public function test_merges_rules_from_all_providers_in_order(): void
    {
        $globalRule  = new ProhibitedWordsRule(['malware']);
        $tenantRule1 = new MaxDocumentSizeRule(100);
        $tenantRule2 = new RequiredMetadataRule(['author']);

        $provider = new CompositeRuleProvider(
            new InMemoryRuleProvider(['t' => [$globalRule]]),
            new InMemoryRuleProvider(['t' => [$tenantRule1, $tenantRule2]]),
        );

        self::assertSame(
            [$globalRule, $tenantRule1, $tenantRule2],
            $provider->rulesFor('t'),
        );
    }

    public function test_passes_through_when_only_one_provider_has_rules_for_tenant(): void
    {
        $rule = new MaxDocumentSizeRule(10);
        $provider = new CompositeRuleProvider(
            new InMemoryRuleProvider(['other-tenant' => [new RequiredMetadataRule(['x'])]]),
            new InMemoryRuleProvider(['t' => [$rule]]),
        );

        self::assertSame([$rule], $provider->rulesFor('t'));
    }
}
