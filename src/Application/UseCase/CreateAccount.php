<?php

declare(strict_types=1);

namespace Application\UseCase;

use Domain\Aggregate\Account;
use Domain\Repository\AccountRepositoryInterface;
use Domain\ValueObject\AccountNumber;
use Domain\ValueObject\IBAN;

final readonly class CreateAccount
{
    public function __construct(private AccountRepositoryInterface $repository) {}

    public function execute(string $id, string $holderName, string $email, string $iban): void
    {
        $account = Account::create(
            $id,
            $holderName,
            $email,
            new IBAN($iban),
            AccountNumber::generate()
        );

        $this->repository->save($account);
    }
}
