<?php

declare(strict_types=1);

namespace App\Employees\Domain\Repository;

use App\Employees\Domain\Entity\Employee;
use App\Employees\Domain\ValueObject\EmployeeId;

interface EmployeeRepository
{
    public function save(Employee $employee): void;

    public function findById(EmployeeId $id): ?Employee;

    /**
     * @return Employee[]
     */
    public function findAll(): array;

    public function remove(Employee $employee): void;
}
