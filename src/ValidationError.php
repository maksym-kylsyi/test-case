<?php

declare(strict_types=1);

namespace App\Validation;

final readonly class ValidationError implements \Stringable
{
    public function __construct(
        public string $ruleName,
        public string $message,
    ) {
    }

    #[\Override]
    public function __toString(): string
    {
        return $this->message;
    }
}
