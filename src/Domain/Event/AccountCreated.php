<?php

declare(strict_types=1);

namespace Domain\Event;

final readonly class AccountCreated extends AbstractDomainEvent
{
    public function __construct(
        string $accountId,
        private string $holderName,
        private string $iban,
        private string $accountNumber,
        private ?string $cardNumber = null,
        private ?string $cvv = null,
        private ?string $email = null
    ) {
        parent::__construct($accountId);
    }

    public function getPayload(): array
    {
        return [
            'holderName' => $this->holderName,
            'iban' => $this->iban,
            'accountNumber' => $this->accountNumber,
            'cardNumber' => $this->cardNumber,
            'cvv' => $this->cvv,
            'email' => $this->email,
        ];
    }
}
