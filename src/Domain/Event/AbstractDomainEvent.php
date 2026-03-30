<?php

declare(strict_types=1);

namespace Domain\Event;

use DateTimeImmutable;

abstract readonly class AbstractDomainEvent implements DomainEvent
{
    private DateTimeImmutable $occurredAt;

    public function __construct(private string $aggregateId)
    {
        $this->occurredAt = new DateTimeImmutable();
    }

    public function getAggregateId(): string
    {
        return $this->aggregateId;
    }

    public function getOccurredAt(): DateTimeImmutable
    {
        return $this->occurredAt;
    }

    abstract public function getPayload(): array;
}
