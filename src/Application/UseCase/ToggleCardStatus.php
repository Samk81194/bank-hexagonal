<?php

declare(strict_types=1);

namespace Application\UseCase;

use Domain\Repository\AccountRepositoryInterface;
use Exception;

final readonly class ToggleCardStatus
{
    public function __construct(private AccountRepositoryInterface $repository) {}

    public function execute(string $accountId): void
    {
        $account = $this->repository->getById($accountId);
        if (!$account) {
            throw new Exception("Account not found.");
        }

        $account->toggleCard();
        $this->repository->save($account);
    }
}
