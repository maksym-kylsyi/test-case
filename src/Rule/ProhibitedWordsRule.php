<?php

declare(strict_types=1);

namespace App\Validation\Rule;

use App\Validation\Document;
use App\Validation\ValidationError;
use App\Validation\ValidationRule;

final readonly class ProhibitedWordsRule implements ValidationRule
{
    /** @var list<string> */
    private array $words;

    /**
     * @param array<array-key, mixed> $words
     */
    public function __construct(array $words)
    {
        if ($words === []) {
            throw new \InvalidArgumentException('At least one prohibited word must be provided.');
        }

        $verified = [];
        foreach ($words as $word) {
            if (!is_string($word) || $word === '') {
                throw new \InvalidArgumentException('Prohibited words must be non-empty strings.');
            }
            $verified[] = $word;
        }

        $this->words = $verified;
    }

    /**
     * @return list<ValidationError>
     */
    #[\Override]
    public function validate(Document $document): array
    {
        $errors = [];
        foreach ($this->words as $word) {
            if (mb_stripos($document->content, $word) !== false) {
                $errors[] = new ValidationError(self::class, "Content contains prohibited word '{$word}'.");
            }
        }

        return $errors;
    }
}
