<?php

declare(strict_types=1);

namespace Domain\Aggregate;

use Domain\Event\AccountCreated;
use Domain\Event\DomainEvent;
use Domain\Event\MoneyDeposited;
use Domain\Event\MoneyWithdrawn;
use Domain\ValueObject\AccountNumber;
use Domain\ValueObject\IBAN;
use Domain\ValueObject\Money;
use Exception;

class Account extends AggregateRoot
{
    private string $id;
    private string $holderName;
    private string $email;
    private IBAN $iban;
    private AccountNumber $number;
    private Money $balance;
    private bool $cardActive = false;
    private ?string $cardNumber = null;
    private ?string $cvv = null;

    public static function create(string $id, string $holderName, string $email, IBAN $iban, AccountNumber $number): self
    {
        $account = new self();
        
        // Generate random 16-digit card number
        $cardNumber = '';
        for ($i = 0; $i < 16; $i++) {
            $cardNumber .= mt_rand(0, 9);
        }

        // Generate random 3-digit CVV
        $cvv = (string) mt_rand(100, 999);

        $account->recordEvent(new AccountCreated(
            $id, 
            $holderName, 
            $iban->toString(), 
            $number->toString(),
            $cardNumber,
            $cvv,
            $email
        ));
        
        return $account;
    }

    public function deposit(Money $amount, string $category = 'DEPOT'): void
    {
        $this->recordEvent(new MoneyDeposited($this->id, $amount->getAmount(), $amount->getCurrency(), $category));
    }

    public function withdraw(Money $amount, string $category = 'AUTRE'): void
    {
        if ($this->balance->subtract($amount)->isNegative()) {
            throw new Exception("Insufficient funds.");
        }
        $this->recordEvent(new MoneyWithdrawn($this->id, $amount->getAmount(), $amount->getCurrency(), $category));
    }

    public function delete(): void
    {
        $this->recordEvent(new \Domain\Event\AccountDeleted($this->id));
    }

    public function toggleCard(): void
    {
        $this->cardActive = !$this->cardActive;
        // Logic for generating card number if not exists could go here via an event
    }

    public function getBalance(): Money
    {
        return $this->balance;
    }

    protected function apply(DomainEvent $event): void
    {
        if ($event instanceof AccountCreated) {
            $this->id = $event->getAggregateId();
            $this->holderName = $event->getPayload()['holderName'];
            $this->email = $event->getPayload()['email'] ?? '';
            $this->iban = IBAN::fromString($event->getPayload()['iban']);
            $this->number = AccountNumber::fromString($event->getPayload()['accountNumber']);
            $this->balance = Money::fromFloat(0);
            $this->cardNumber = $event->getPayload()['cardNumber'];
            $this->cvv = $event->getPayload()['cvv'];
            $this->cardActive = true; // Automatically active
        }

        if ($event instanceof MoneyDeposited) {
            $this->balance = $this->balance->add(Money::fromFloat($event->getPayload()['amount'], $event->getPayload()['currency'] ?? 'EUR'));
        }

        if ($event instanceof MoneyWithdrawn) {
            $this->balance = $this->balance->subtract(Money::fromFloat($event->getPayload()['amount'], $event->getPayload()['currency'] ?? 'EUR'));
        }
    }

    protected static function createEmpty(string $id): self
    {
        $account = new self();
        $account->id = $id;
        return $account;
    }
}
