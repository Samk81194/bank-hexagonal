<?php

declare(strict_types=1);

namespace Application\UseCase;

use Domain\Repository\AccountRepositoryInterface;
use Domain\ValueObject\Money;
use Exception;

final readonly class TransferMoney
{
    public function __construct(private AccountRepositoryInterface $repository) {}

    public function execute(string $fromId, string $toId, float $amount, string $currency, string $category = 'VIREMENT'): void
    {
        $from = $this->repository->getById($fromId);
        $to = $this->repository->getById($toId);

        if (!$from || !$to) {
            throw new Exception("Account(s) not found.");
        }

        $money = Money::fromFloat($amount, $currency);

        $from->withdraw($money, $category);
        $to->deposit($money, $category);

        $this->repository->save($from);
        $this->repository->save($to);
    }
}
