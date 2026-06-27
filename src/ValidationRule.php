<?php

declare(strict_types=1);

namespace App\Validation;

interface ValidationRule
{
    /**
     * @return list<ValidationError> Empty list means the rule passed.
     */
    public function validate(Document $document): array;
}
