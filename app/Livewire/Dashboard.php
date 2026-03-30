<?php

namespace App\Livewire;

use Domain\Repository\AccountRepositoryInterface;
use Livewire\Component;

class Dashboard extends Component
{
    /** @var array Account projection mapping */
    public array $accounts = [];

    /** @var float Sum of all account balances */
    public float $totalBalance = 0;

    public function mount(AccountRepositoryInterface $repository)
    {
        $domainAccounts = $repository->getAll();
        
        foreach ($domainAccounts as $account) {
            $this->accounts[] = [
                'uuid' => $this->getAccountId($account),
                'holder_name' => $this->getHolderName($account),
                'balance' => $account->getBalance()->getAmount(),
                'currency' => $account->getBalance()->getCurrency(),
                'account_number' => $this->getAccountNumber($account),
                'card_number' => $this->getCardNumber($account),
            ];
            $this->totalBalance += $account->getBalance()->getAmount();
        }
    }

    public function render()
    {
        return view('livewire.dashboard')
            ->layout('layouts.app', ['title' => 'Tableau de bord']);
    }

    /**
     * Extract the unique identifier from the account aggregate using reflection.
     * This bypasses domain encapsulation for projection purposes in the UI layer.
     *
     * @param object $account
     * @return string
     */
    private function getAccountId($account): string
    {
        $reflector = new \ReflectionClass($account);
        $property = $reflector->getProperty('id');
        $property->setAccessible(true);
        return $property->getValue($account);
    }

    private function getHolderName($account): string
    {
        $reflector = new \ReflectionClass($account);
        $property = $reflector->getProperty('holderName');
        $property->setAccessible(true);
        return $property->getValue($account);
    }

    private function getAccountNumber($account): string
    {
        $reflector = new \ReflectionClass($account);
        $property = $reflector->getProperty('number');
        $property->setAccessible(true);
        return $property->getValue($account)->toString();
    }

    private function getCardNumber($account): string
    {
        $reflector = new \ReflectionClass($account);
        $property = $reflector->getProperty('cardNumber');
        $property->setAccessible(true);
        return $property->getValue($account) ?? 'N/A';
    }
}
