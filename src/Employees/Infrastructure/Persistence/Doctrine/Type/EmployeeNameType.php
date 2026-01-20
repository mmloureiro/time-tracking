<?php

declare(strict_types=1);

namespace App\Employees\Infrastructure\Persistence\Doctrine\Type;

use App\Employees\Domain\ValueObject\EmployeeName;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;

final class EmployeeNameType extends StringType
{
    private const TYPE_NAME = 'employee_name';

    public function convertToDatabaseValue($value, AbstractPlatform $platform): ?string
    {
        if (null === $value) {
            return null;
        }

        if ($value instanceof EmployeeName) {
            return $value->value();
        }

        return $value;
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): ?EmployeeName
    {
        if (null === $value || $value instanceof EmployeeName) {
            return $value;
        }

        return new EmployeeName($value);
    }

    public function getName(): string
    {
        return self::TYPE_NAME;
    }

    public function requiresSQLCommentHint(AbstractPlatform $platform): bool
    {
        return true;
    }
}
