<?php

declare(strict_types=1);

namespace App\Employees\Infrastructure\Persistence\Doctrine\Type;

use App\Employees\Domain\ValueObject\EmployeeId;
use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Types\StringType;

final class EmployeeIdType extends StringType
{
    private const TYPE_NAME = 'employee_id';

    public function convertToDatabaseValue($value, AbstractPlatform $platform): ?string
    {
        if (null === $value) {
            return null;
        }

        if ($value instanceof EmployeeId) {
            return $value->value();
        }

        return $value;
    }

    public function convertToPHPValue($value, AbstractPlatform $platform): ?EmployeeId
    {
        if (null === $value || $value instanceof EmployeeId) {
            return $value;
        }

        return new EmployeeId($value);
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
