<?php

declare(strict_types=1);

namespace App\Employees\Domain\ValueObject;

final class EmployeeName
{
    private string $value;

    public function __construct(string $value)
    {
        $this->ensureIsValid($value);
        $this->value = $value;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    private function ensureIsValid(string $value): void
    {
        if (empty(trim($value))) {
            throw new \InvalidArgumentException('Employee name cannot be empty');
        }

        if (strlen($value) > 255) {
            throw new \InvalidArgumentException('Employee name cannot exceed 255 characters');
        }
    }
}
