<?php

declare(strict_types=1);

namespace App\Employees\Domain\Entity;

use App\Employees\Domain\ValueObject\EmployeeEmail;
use App\Employees\Domain\ValueObject\EmployeeId;
use App\Employees\Domain\ValueObject\EmployeeName;

class Employee
{
    private EmployeeId $id;

    private EmployeeName $name;

    private EmployeeEmail $email;

    private bool $isActive;

    private \DateTimeImmutable $createdAt;

    private ?\DateTimeImmutable $updatedAt;

    public function __construct(
        EmployeeId $id,
        EmployeeName $name,
        EmployeeEmail $email,
        bool $isActive = true
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->isActive = $isActive;
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = null;
    }

    public static function create(
        EmployeeId $id,
        EmployeeName $name,
        EmployeeEmail $email
    ): self {
        return new self($id, $name, $email);
    }

    public function id(): EmployeeId
    {
        return $this->id;
    }

    public function name(): EmployeeName
    {
        return $this->name;
    }

    public function email(): EmployeeEmail
    {
        return $this->email;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function createdAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function updateName(EmployeeName $name): void
    {
        $this->name = $name;
        $this->markAsUpdated();
    }

    public function updateEmail(EmployeeEmail $email): void
    {
        $this->email = $email;
        $this->markAsUpdated();
    }

    public function activate(): void
    {
        $this->isActive = true;
        $this->markAsUpdated();
    }

    public function deactivate(): void
    {
        $this->isActive = false;
        $this->markAsUpdated();
    }

    private function markAsUpdated(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
