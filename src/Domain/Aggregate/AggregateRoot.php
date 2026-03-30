<?php

declare(strict_types=1);

namespace Domain\Aggregate;

use Domain\Event\DomainEvent;

abstract class AggregateRoot
{
    /** @var DomainEvent[] */
    private array $recordedEvents = [];

    protected function recordEvent(DomainEvent $event): void
    {
        $this->recordedEvents[] = $event;
        $this->apply($event);
    }

    public function getRecordedEvents(): array
    {
        $events = $this->recordedEvents;
        $this->recordedEvents = [];
        return $events;
    }

    abstract protected function apply(DomainEvent $event): void;

    public static function reconstituteFromEvents(string $id, array $events): self
    {
        $aggregate = static::createEmpty($id);
        foreach ($events as $event) {
            $aggregate->apply($event);
        }
        return $aggregate;
    }

    abstract protected static function createEmpty(string $id): self;
}
