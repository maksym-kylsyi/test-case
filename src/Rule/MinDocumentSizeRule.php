<?php

declare(strict_types=1);

namespace App\Validation\Rule;

use App\Validation\Document;
use App\Validation\ValidationError;
use App\Validation\ValidationRule;

final readonly class MinDocumentSizeRule implements ValidationRule
{
    public function __construct(private int $minBytes)
    {
        if ($minBytes < 0) {
            throw new \InvalidArgumentException('minBytes must be >= 0.');
        }
    }

    /**
     * @return list<ValidationError>
     */
    #[\Override]
    public function validate(Document $document): array
    {
        $size = mb_strlen($document->content, '8bit');
        if ($size < $this->minBytes) {
            return [
                new ValidationError(self::class, "Content size {$size} bytes is below minimum of {$this->minBytes} bytes."),
            ];
        }

        return [];
    }
}
