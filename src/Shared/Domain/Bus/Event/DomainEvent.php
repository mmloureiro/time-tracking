<?php

declare(strict_types=1);

namespace App\Shared\Domain\Bus\Event;

interface DomainEvent
{
    public function occurredOn(): \DateTimeImmutable;

    public function eventName(): string;

    /**
     * @return array<string, mixed>
     */
    public function toPrimitives(): array;
}
