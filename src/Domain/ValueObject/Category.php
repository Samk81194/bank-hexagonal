<?php

declare(strict_types=1);

namespace Domain\ValueObject;

use InvalidArgumentException;

final readonly class Category
{
    private const ALLOWED = [
        'ALIMENTATION',
        'LOYER',
        'TRANSPORTS',
        'LOISIRS',
        'SANTE',
        'AUTRE',
        'SALAIRE',
        'VIREMENT',
        'DEPOT'
    ];

    private function __construct(private string $value) {}

    public static function fromString(string $value): self
    {
        $upper = strtoupper($value);
        if (!in_array($upper, self::ALLOWED)) {
            return new self('AUTRE');
        }
        return new self($upper);
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function getIcon(): string
    {
        return match($this->value) {
            'ALIMENTATION' => 'shopping-cart',
            'LOYER' => 'home',
            'TRANSPORTS' => 'truck',
            'LOISIRS' => 'ticket',
            'SANTE' => 'heart',
            'SALAIRE' => 'cash',
            'VIREMENT' => 'switch-horizontal',
            'DEPOT' => 'plus-circle',
            default => 'dots-circle-horizontal'
        };
    }
}
