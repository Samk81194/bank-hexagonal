<?php

declare(strict_types=1);

namespace Application\UseCase;

use Domain\Repository\AccountRepositoryInterface;
use Domain\ValueObject\Money;
use Exception;

final readonly class WithdrawMoney
{
    public function __construct(private AccountRepositoryInterface $repository) {}

    public function execute(string $accountId, float $amount, string $currency, string $category = 'AUTRE'): void
    {
        $account = $this->repository->getById($accountId);
        if (!$account) {
            throw new Exception("Account not found.");
        }

        $account->withdraw(Money::fromFloat($amount, $currency), $category);
        $this->repository->save($account);
    }
}
