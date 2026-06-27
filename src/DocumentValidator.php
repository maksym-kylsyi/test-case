<?php

declare(strict_types=1);

namespace App\Validation;

use App\Validation\Provider\RuleProvider;

final readonly class DocumentValidator
{
    public function __construct(private RuleProvider $provider)
    {
    }

    public function validate(Document $document): ValidationResult
    {
        $errors = [];
        foreach ($this->provider->rulesFor($document->tenantId) as $rule) {
            foreach ($rule->validate($document) as $error) {
                $errors[] = $error;
            }
        }

        return new ValidationResult($errors);
    }
}
