<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Eloquent;

use App\Models\AccountModel;
use Domain\Aggregate\Account;
use Domain\Repository\AccountRepositoryInterface;
use Domain\Repository\EventStoreInterface;
use Domain\Event\AccountCreated;
use Domain\Event\MoneyDeposited;
use Domain\Event\MoneyWithdrawn;

final class EloquentAccountRepository implements AccountRepositoryInterface
{
    public function __construct(
        private \Domain\Repository\EventStoreInterface $eventStore,
        private \App\Services\EmailService $emailService
    ) {}

    public function save(Account $account): void
    {
        $events = $account->getRecordedEvents();
        
        // 1. Append to Event Store
        $this->eventStore->append($events);

        // 2. Simple Projection & Notifications
        foreach ($events as $event) {
            $this->project($event);
            
            if ($event instanceof AccountCreated) {
                $payload = $event->getPayload();
                if (!empty($payload['email'])) {
                    $this->emailService->sendWelcomeEmail(
                        $payload['email'],
                        $payload['holderName'],
                        $payload['accountNumber'],
                        $payload['cardNumber']
                    );
                }
            }
        }
    }

    public function getById(string $id): ?Account
    {
        $events = $this->eventStore->getEventsFor($id);
        if (empty($events)) return null;

        return Account::reconstituteFromEvents($id, $events);
    }

    public function getAll(): array
    {
        $ids = AccountModel::pluck('id')->toArray();
        $accounts = [];
        foreach ($ids as $id) {
            $accounts[] = $this->getById($id);
        }
        return array_filter($accounts);
    }

    private function project($event): void
    {
        $id = $event->getAggregateId();
        $payload = $event->getPayload();

        if ($event instanceof AccountCreated) {
            AccountModel::create([
                'id' => $id,
                'holder_name' => $payload['holderName'],
                'email' => $payload['email'] ?? '',
                'iban' => $payload['iban'],
                'account_number' => $payload['accountNumber'],
                'balance' => 0,
                'currency' => 'EUR',
                'card_number' => $payload['cardNumber'],
                'cvv' => $payload['cvv'],
                'card_active' => true,
            ]);
        }

        if ($event instanceof MoneyDeposited) {
            $model = AccountModel::find($id);
            if ($model) {
                $model->increment('balance', $payload['amount']);
            }
        }

        if ($event instanceof MoneyWithdrawn) {
            $model = AccountModel::find($id);
            if ($model) {
                $model->decrement('balance', $payload['amount']);
            }
        }

        if ($event instanceof \Domain\Event\AccountDeleted) {
            AccountModel::destroy($id);
        }
    }
}
