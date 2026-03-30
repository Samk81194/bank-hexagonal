<?php

declare(strict_types=1);

namespace Application\UseCase;

use Domain\Repository\AccountRepositoryInterface;

final class DeleteAccount
{
    public function __construct(
        private AccountRepositoryInterface $repository
    ) {}

    public function execute(string $accountId): void
    {
        $account = $this->repository->getById($accountId);
        
        if ($account) {
            $account->delete();
            $this->repository->save($account);
        }
    }
}
