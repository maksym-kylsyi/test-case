<?php

declare(strict_types=1);

namespace App\Validation;

final readonly class ValidationResult
{
    /** @var list<ValidationError> */
    private array $errors;

    /**
     * @param array<array-key, mixed> $errors
     */
    public function __construct(array $errors)
    {
        $verified = [];
        foreach ($errors as $error) {
            if (!$error instanceof ValidationError) {
                throw new \InvalidArgumentException('ValidationResult expects a list of ValidationError.');
            }
            $verified[] = $error;
        }

        $this->errors = $verified;
    }

    public function isValid(): bool
    {
        return $this->errors === [];
    }

    /**
     * @return list<ValidationError>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * @return list<string>
     */
    public function messages(): array
    {
        return array_map(static fn (ValidationError $e): string => $e->message, $this->errors);
    }
}
