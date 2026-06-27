<?php

declare(strict_types=1);

namespace App\Validation\Provider;

use App\Validation\ValidationRule;

final readonly class InMemoryRuleProvider implements RuleProvider
{
    /** @var array<string, list<ValidationRule>> */
    private array $rulesByTenant;

    /**
     * @param array<string, array<array-key, mixed>> $rulesByTenant
     */
    public function __construct(array $rulesByTenant = [])
    {
        $verifiedRulesByTenant = [];

        foreach ($rulesByTenant as $tenantId => $rules) {
            $verifiedRulesByTenant[$tenantId] = self::verifyRules($tenantId, $rules);
        }

        $this->rulesByTenant = $verifiedRulesByTenant;
    }

    /**
     * @return list<ValidationRule>
     */
    #[\Override]
    public function rulesFor(string $tenantId): array
    {
        return $this->rulesByTenant[$tenantId] ?? [];
    }

    /**
     * @param array<array-key, mixed> $rules
     * @return list<ValidationRule>
     */
    private static function verifyRules(string $tenantId, array $rules): array
    {
        $verified = [];
        foreach ($rules as $rule) {
            if (!$rule instanceof ValidationRule) {
                throw new \InvalidArgumentException("Tenant '{$tenantId}' has a non-ValidationRule entry.");
            }
            $verified[] = $rule;
        }

        return $verified;
    }
}
