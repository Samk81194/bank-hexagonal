<?php

declare(strict_types=1);

namespace Domain\Event;

final readonly class MoneyWithdrawn extends AbstractDomainEvent
{
    public function __construct(
        string $accountId,
        private float $amount,
        private string $currency,
        private string $category = 'AUTRE'
    ) {
        parent::__construct($accountId);
    }

    public function getPayload(): array
    {
        return [
            'amount' => $this->amount,
            'currency' => $this->currency,
            'category' => $this->category,
        ];
    }
}
