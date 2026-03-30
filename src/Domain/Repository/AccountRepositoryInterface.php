<?php

declare(strict_types=1);

namespace Domain\Repository;

use Domain\Aggregate\Account;

interface AccountRepositoryInterface
{
    public function save(Account $account): void;
    public function getById(string $id): ?Account;

    /** @return Account[] */
    public function getAll(): array;
}
