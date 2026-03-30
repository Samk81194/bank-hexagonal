<?php

declare(strict_types=1);

namespace Domain\Event;

use DateTimeImmutable;

interface DomainEvent
{
    public function getAggregateId(): string;
    public function getOccurredAt(): DateTimeImmutable;
    public function getPayload(): array;
}
