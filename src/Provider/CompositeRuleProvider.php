<?php

declare(strict_types=1);

namespace App\Validation\Provider;

use App\Validation\ValidationRule;

final readonly class CompositeRuleProvider implements RuleProvider
{
    /** @var list<RuleProvider> */
    private array $providers;

    /**
     * @param RuleProvider ...$providers
     */
    public function __construct(RuleProvider ...$providers)
    {
        $this->providers = array_values($providers);
    }

    /**
     * @return list<ValidationRule>
     */
    #[\Override]
    public function rulesFor(string $tenantId): array
    {
        $rules = [];
        foreach ($this->providers as $provider) {
            foreach ($provider->rulesFor($tenantId) as $rule) {
                $rules[] = $rule;
            }
        }

        return $rules;
    }
}
