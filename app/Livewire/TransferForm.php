<?php

namespace App\Livewire;

use Application\UseCase\TransferMoney;
use Domain\Repository\AccountRepositoryInterface;
use Livewire\Component;
use Livewire\Attributes\Rule;

class TransferForm extends Component
{
    public string $fromAccountId = '';
    
    #[Rule('required')]
    public string $toAccountId = '';

    #[Rule('required|numeric|min:0.01')]
    public float $amount = 0;

    #[Rule('required')]
    public string $category = 'VIREMENT';

    public array $categories = [
        'VIREMENT' => 'Virement',
        'LOISIRS' => 'Loisirs',
        'ALIMENTATION' => 'Alimentation',
        'LOYER' => 'Loyer',
        'AUTRE' => 'Autre',
    ];

    public array $otherAccounts = [];

    public function mount(string $fromAccountId, AccountRepositoryInterface $repository)
    {
        $this->fromAccountId = $fromAccountId;
        $all = $repository->getAll();
        
        foreach ($all as $acc) {
            $id = $this->getProperty($acc, 'id');
            if ($id !== $fromAccountId) {
                $this->otherAccounts[] = [
                    'id' => $id,
                    'holder_name' => $this->getProperty($acc, 'holderName'),
                    'number' => $this->getProperty($acc, 'number')->toString(),
                ];
            }
        }
    }

    public function save(TransferMoney $useCase)
    {
        $this->validate();

        try {
            $useCase->execute($this->fromAccountId, $this->toAccountId, $this->amount, 'EUR', $this->category);
            
            session()->flash('success', 'Transfert effectué avec succès !');
            return $this->redirect('/', navigate: true);
        } catch (\Exception $e) {
            $this->addError('amount', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.transfer-form')
            ->layout('layouts.app', ['title' => 'Virement bancaire']);
    }

    private function getProperty($object, string $propertyName)
    {
        $reflector = new \ReflectionClass($object);
        $property = $reflector->getProperty($propertyName);
        $property->setAccessible(true);
        return $property->getValue($object);
    }
}
