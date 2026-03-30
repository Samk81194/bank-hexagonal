<?php

namespace App\Livewire;

use Domain\Repository\AccountRepositoryInterface;
use Domain\Repository\EventStoreInterface;
use Domain\Event\AccountCreated;
use Domain\Event\MoneyDeposited;
use Domain\Event\MoneyWithdrawn;
use Livewire\Component;

class AccountDetail extends Component
{
    public string $accountId;
    public array $account = [];
    public array $transactions = [];

    public function mount(string $accountId, AccountRepositoryInterface $repository, EventStoreInterface $eventStore)
    {
        $this->accountId = $accountId;
        $domainAccount = $repository->getById($accountId);

        if (!$domainAccount) {
            return $this->redirect('/', navigate: true);
        }

        $this->account = [
            'uuid' => $accountId,
            'holder_name' => $this->getProperty($domainAccount, 'holderName'),
            'balance' => $domainAccount->getBalance()->getAmount(),
            'currency' => $domainAccount->getBalance()->getCurrency(),
            'iban' => $this->getProperty($domainAccount, 'iban')->toString(),
            'number' => $this->getProperty($domainAccount, 'number')->toString(),
        ];

        // Fetch events for transaction history
        $events = $eventStore->getEventsFor($accountId);
        
        foreach ($events as $event) {
            $type = 'unknown';
            $amount = 0;
            $icon = 'plus';
            $color = 'text-emerald-400';

            if ($event instanceof AccountCreated) {
                $type = 'Création du compte';
                $icon = 'sparkles';
                $color = 'text-accent';
            } elseif ($event instanceof MoneyDeposited) {
                $type = 'Dépôt';
                $amount = $event->getPayload()['amount'];
                $category = $event->getPayload()['category'] ?? 'DEPOT';
                $icon = 'arrow-down';
                $color = 'text-emerald-400';
            } elseif ($event instanceof MoneyWithdrawn) {
                $type = 'Retrait / Transfert';
                $amount = -$event->getPayload()['amount'];
                $category = $event->getPayload()['category'] ?? 'AUTRE';
                $icon = 'arrow-up';
                $color = 'text-rose-500';
            }

            $this->transactions[] = [
                'type' => $type,
                'amount' => $amount,
                'category' => $category ?? 'SYSTEME',
                'date' => $event->getOccurredAt()->format('d/m/Y H:i'),
                'icon' => $icon,
                'color' => $color,
            ];
        }

        // Sort by date descending
        usort($this->transactions, fn($a, $b) => $b['date'] <=> $a['date']);
    }

    public function render()
    {
        return view('livewire.account-detail')
            ->layout('layouts.app', ['title' => 'Détails du compte']);
    }

    public function deleteAccount()
    {
        $useCase = app(\Application\UseCase\DeleteAccount::class);
        $useCase->execute($this->accountId);
        
        session()->flash('message', 'Le compte a été supprimé avec succès.');
        return $this->redirect('/', navigate: true);
    }

    private function getProperty($object, string $propertyName)
    {
        $reflector = new \ReflectionClass($object);
        $property = $reflector->getProperty($propertyName);
        $property->setAccessible(true);
        return $property->getValue($object);
    }
}
