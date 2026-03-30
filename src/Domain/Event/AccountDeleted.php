<?php

declare(strict_types=1);

namespace Domain\Event;

final readonly class AccountDeleted extends AbstractDomainEvent
{
    public function getPayload(): array
    {
        return [];
    }
}
