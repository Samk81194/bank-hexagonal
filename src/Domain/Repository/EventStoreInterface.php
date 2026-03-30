<?php

declare(strict_types=1);

namespace Domain\Repository;

use Domain\Event\DomainEvent;

interface EventStoreInterface
{
    /** @param DomainEvent[] $events */
    public function append(array $events): void;

    /** @return DomainEvent[] */
    public function getEventsFor(string $aggregateId): array;
}
