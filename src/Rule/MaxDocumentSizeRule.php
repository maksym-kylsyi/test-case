<?php

declare(strict_types=1);

namespace App\Validation\Rule;

use App\Validation\Document;
use App\Validation\ValidationError;
use App\Validation\ValidationRule;

final readonly class MaxDocumentSizeRule implements ValidationRule
{
    public function __construct(private int $maxBytes)
    {
        if ($maxBytes < 0) {
            throw new \InvalidArgumentException('maxBytes must be >= 0.');
        }
    }

    /**
     * @return list<ValidationError>
     */
    #[\Override]
    public function validate(Document $document): array
    {
        $size = mb_strlen($document->content, '8bit');
        if ($size > $this->maxBytes) {
            return [
                new ValidationError(self::class, "Content size {$size} bytes exceeds maximum of {$this->maxBytes} bytes."),
            ];
        }

        return [];
    }
}
