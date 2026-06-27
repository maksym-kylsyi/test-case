<?php

declare(strict_types=1);

namespace App\Validation\Rule;

use App\Validation\Document;
use App\Validation\ValidationError;
use App\Validation\ValidationRule;

final readonly class RequiredMetadataRule implements ValidationRule
{
    /** @var list<string> */
    private array $requiredKeys;

    /**
     * @param array<array-key, mixed> $requiredKeys
     */
    public function __construct(array $requiredKeys)
    {
        if ($requiredKeys === []) {
            throw new \InvalidArgumentException('At least one required key must be provided.');
        }

        $verified = [];
        foreach ($requiredKeys as $key) {
            if (!is_string($key) || $key === '') {
                throw new \InvalidArgumentException('Required keys must be non-empty strings.');
            }
            $verified[] = $key;
        }

        $this->requiredKeys = $verified;
    }

    /**
     * @return list<ValidationError>
     */
    #[\Override]
    public function validate(Document $document): array
    {
        $errors = [];
        foreach ($this->requiredKeys as $key) {
            $value = $document->metadata[$key] ?? null;

            if ($value === null || $value === '') {
                $errors[] = new ValidationError(self::class, "Missing required metadata field '{$key}'.");
            }
        }

        return $errors;
    }
}
