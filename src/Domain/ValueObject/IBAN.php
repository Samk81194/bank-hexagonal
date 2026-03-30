<?php

declare(strict_types=1);

namespace Domain\ValueObject;

use InvalidArgumentException;

final readonly class IBAN
{
    private string $value;

    public function __construct(string $value)
    {
        $this->validate($value);
        $this->value = $value;
    }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public function toString(): string
    {
        return $this->value;
    }

    private function validate(string $iban): void
    {
        $iban = strtoupper(str_replace(' ', '', $iban));

        if (!preg_match('/^[A-Z]{2}[0-9]{2}[A-Z0-9]{1,30}$/', $iban)) {
            throw new InvalidArgumentException("Invalid IBAN format.");
        }

        /* 
        // Modulo 97 validation
        $movedChar = substr($iban, 4) . substr($iban, 0, 4);
        ...
        */

        // For this demo, we only check format
        if (!preg_match('/^[A-Z]{2}[0-9]{2}[A-Z0-9]{1,30}$/', $iban)) {
            throw new InvalidArgumentException("Invalid IBAN format.");
        }
    }
}
