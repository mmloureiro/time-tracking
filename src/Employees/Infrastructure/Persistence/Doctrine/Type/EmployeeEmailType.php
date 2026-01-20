<?php

declare(strict_types=1);

namespace App\Employees\Infrastructure\Persistence\Doctrine\Type;

use App\Employees\Domain\ValueObject\EmployeeEmail;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;

final class EmployeeEmailType extends StringType
{
    private const TYPE_NAME = 'employee_email';

    public function convertToDatabaseValue($value, AbstractPlatform $platform): ?string
    {
        if (null === $value) {
            return null;
        }

        if ($value instanceof EmployeeEmail) {
            return $value->value();
        }

        return $value;
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): ?EmployeeEmail
    {
        if (null === $value || $value instanceof EmployeeEmail) {
            return $value;
        }

        return new EmployeeEmail($value);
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
