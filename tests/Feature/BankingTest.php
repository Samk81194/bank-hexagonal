<?php

use Application\UseCase\CreateAccount;
use Application\UseCase\DepositMoney;
use Application\UseCase\TransferMoney;
use Domain\Repository\AccountRepositoryInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

it('completes a full banking workflow with event sourcing', function () {
    $repository = app(AccountRepositoryInterface::class);
    
    $createUseCase = new CreateAccount($repository);
    $depositUseCase = new DepositMoney($repository);
    $transferUseCase = new TransferMoney($repository);

    $aliceId = (string) Str::uuid();
    $bobId = (string) Str::uuid();

    // 1. Create Accounts
    $createUseCase->execute($aliceId, 'Alice', 'FR7630006000011234567890123'); // Valid FR IBAN logic
    $createUseCase->execute($bobId, 'Bob', 'FR7630006000011234567890124');

    // 2. Deposit for Alice
    $depositUseCase->execute($aliceId, 1000.0, 'EUR');

    // 3. Transfer from Alice to Bob
    $transferUseCase->execute($aliceId, $bobId, 400.0, 'EUR');

    // 4. Verify reconstruction via Repository
    $alice = $repository->getById($aliceId);
    $bob = $repository->getById($bobId);

    expect($alice->getBalance()->getAmount())->toBe(600.0);
    expect($bob->getBalance()->getAmount())->toBe(400.0);

    // 5. Verify insufficient funds
    expect(fn() => $alice->withdraw(\Domain\ValueObject\Money::fromFloat(1000)))
        ->toThrow(Exception::class, "Insufficient funds.");
});
