<?php

declare(strict_types=1);

namespace Domain\ValueObject;

use InvalidArgumentException;

final readonly class Money
{
    private function __construct(
        private float $amount,
        private string $currency = 'EUR'
    ) {
        if ($this->amount < 0) {
            // Dans le domaine bancaire, Money peut être négatif pour un solde, 
            // mais souvent les opérations (dépôt/retrait) utilisent des montants positifs.
            // Pour ce VO, on autorise le négatif mais on valide la devise.
        }

        if (strlen($this->currency) !== 3) {
            throw new InvalidArgumentException("Invalid currency code.");
        }
    }

    public static function fromFloat(float $amount, string $currency = 'EUR'): self
    {
        return new self($amount, strtoupper($currency));
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function add(self $other): self
    {
        $this->assertSameCurrency($other);
        return new self($this->amount + $other->amount, $this->currency);
    }

    public function subtract(self $other): self
    {
        $this->assertSameCurrency($other);
        return new self($this->amount - $other->amount, $this->currency);
    }

    public function isGreaterThan(self $other): bool
    {
        $this->assertSameCurrency($other);
        return $this->amount > $other->amount;
    }

    public function isNegative(): bool
    {
        return $this->amount < 0;
    }

    private function assertSameCurrency(self $other): void
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidArgumentException("Currencies do not match.");
        }
    }
}
