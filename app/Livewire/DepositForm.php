<?php

namespace App\Livewire;

use Application\UseCase\DepositMoney;
use Livewire\Component;
use Livewire\Attributes\Rule;

class DepositForm extends Component
{
    public string $accountId = '';

    #[Rule('required|numeric|min:0.01')]
    public float $amount = 0;

    #[Rule('required')]
    public string $category = 'DEPOT';

    public array $categories = [
        'DEPOT' => 'Dépôt',
        'SALAIRE' => 'Salaire',
        'AUTRE' => 'Autre',
    ];

    public function mount(string $accountId = '')
    {
        $this->accountId = $accountId;
    }

    public function save(DepositMoney $useCase)
    {
        $this->validate();

        try {
            $useCase->execute($this->accountId, $this->amount, 'EUR', $this->category);
            
            session()->flash('success', 'Dépôt effectué avec succès !');
            return $this->redirect('/', navigate: true);
        } catch (\Exception $e) {
            $this->addError('amount', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.deposit-form')
            ->layout('layouts.app', ['title' => 'Déposer de l\'argent']);
    }
}
