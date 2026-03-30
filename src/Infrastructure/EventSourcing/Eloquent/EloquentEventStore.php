<?php

declare(strict_types=1);

namespace Infrastructure\EventSourcing\Eloquent;

use App\Models\EventModel;
use Domain\Event\DomainEvent;
use Domain\Repository\EventStoreInterface;
use DateTimeImmutable;

final class EloquentEventStore implements EventStoreInterface
{
    private array $eventMap = [
        'AccountCreated' => \Domain\Event\AccountCreated::class,
        'MoneyDeposited' => \Domain\Event\MoneyDeposited::class,
        'MoneyWithdrawn' => \Domain\Event\MoneyWithdrawn::class,
        'AccountDeleted' => \Domain\Event\AccountDeleted::class,
    ];

    public function append(array $events): void
    {
        foreach ($events as $event) {
            $classParts = explode('\\', get_class($event));
            $type = end($classParts);

            EventModel::create([
                'aggregate_id' => $event->getAggregateId(),
                'event_type' => $type,
                'payload' => $event->getPayload(),
                'occurred_at' => $event->getOccurredAt()->format('Y-m-d H:i:s'),
            ]);
        }
    }

    public function getEventsFor(string $aggregateId): array
    {
        $rows = EventModel::where('aggregate_id', $aggregateId)
            ->orderBy('id', 'asc')
            ->get();

        $events = [];
        foreach ($rows as $row) {
            $class = $this->eventMap[$row->event_type] ?? null;
            if (!$class) continue;

            $payload = $row->payload;
            
            // Reconstruct the event using reflection or static factory
            // For simplicity here, we assume a constructor structure matches our events.
            if ($row->event_type === 'AccountCreated') {
                $events[] = new $class(
                    $row->aggregate_id,
                    $payload['holderName'],
                    $payload['iban'],
                    $payload['accountNumber'],
                    $payload['cardNumber'] ?? null,
                    $payload['cvv'] ?? null,
                    $payload['email'] ?? null
                );
            } elseif ($row->event_type === 'AccountDeleted') {
                $events[] = new $class($row->aggregate_id);
            } else {
                $events[] = new $class(
                    $row->aggregate_id,
                    (float) $payload['amount'],
                    $payload['currency'] ?? 'EUR'
                );
            }
        }

        return $events;
    }
}
