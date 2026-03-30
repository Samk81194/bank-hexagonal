<?php

declare(strict_types=1);

namespace Domain\ValueObject;

use InvalidArgumentException;

final readonly class AccountNumber
{
    private function __construct(private string $number)
    {
        if (!preg_match('/^[0-9]{11}$/', $this->number)) {
            throw new InvalidArgumentException("Account number must be 11 digits.");
        }
    }

    public static function fromString(string $number): self
    {
        return new self($number);
    }

    public static function generate(): self
    {
        // Simple deterministic generator (in real world, might need a salt or more logic)
        return new self(str_pad((string) mt_rand(0, 99999999999), 11, '0', STR_PAD_LEFT));
    }

    public function toString(): string
    {
        return $this->number;
    }

    public function equals(self $other): bool
    {
        return $this->number === $other->number;
    }
}
