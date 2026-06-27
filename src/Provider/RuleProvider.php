<?php

declare(strict_types=1);

namespace App\Validation\Provider;

use App\Validation\ValidationRule;

interface RuleProvider
{
    /**
     * @return list<ValidationRule>
     */
    public function rulesFor(string $tenantId): array;
}
