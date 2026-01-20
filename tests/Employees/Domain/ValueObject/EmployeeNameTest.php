<?php

declare(strict_types=1);

namespace App\Tests\Employees\Domain\ValueObject;

use App\Employees\Domain\ValueObject\EmployeeName;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class EmployeeNameTest extends TestCase
{
    public function testItCreatesAValidEmployeeName(): void
    {
        $name = new EmployeeName('Juan Pérez');

        $this->assertEquals('Juan Pérez', $name->value());
        $this->assertEquals('Juan Pérez', (string) $name);
    }

    public function testItThrowsExceptionWhenNameIsEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Employee name cannot be empty');

        new EmployeeName('');
    }

    public function testItThrowsExceptionWhenNameIsOnlySpaces(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Employee name cannot be empty');

        new EmployeeName('   ');
    }

    public function testItThrowsExceptionWhenNameExceedsMaxLength(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Employee name cannot exceed 255 characters');

        new EmployeeName(str_repeat('a', 256));
    }

    public function testItAcceptsNameWithExactlyMaxLength(): void
    {
        $longName = str_repeat('a', 255);
        $name = new EmployeeName($longName);

        $this->assertEquals($longName, $name->value());
    }
}
