<?php

namespace App\Livewire;

use Application\UseCase\CreateAccount;
use Application\UseCase\DepositMoney;
use Domain\ValueObject\IBAN;
use Livewire\Component;
use Livewire\Attributes\Rule;
use Illuminate\Support\Str;

class CreateAccountForm extends Component
{
    #[Rule('required|min:3|max:50')]
    public string $holderName = '';

    #[Rule('required|email')]
    public string $email = '';

    #[Rule('required|numeric|min:0')]
    public float $initialDeposit = 0;

    public function save(CreateAccount $createUseCase, DepositMoney $depositUseCase)
    {
        $this->validate();

        try {
            $id = (string) \Illuminate\Support\Str::uuid();
            // Generate a fake but valid-looking IBAN for the demo
            $iban = "FR76300060000112345678901" . rand(10, 99); 

            $createUseCase->execute($id, $this->holderName, $this->email, $iban);
            
            if ($this->initialDeposit > 0) {
                $depositUseCase->execute($id, $this->initialDeposit, 'EUR', 'OUVERTURE');
            }

            session()->flash('success', 'Compte créé avec succès !');
            return $this->redirect('/', navigate: true);
        } catch (\Exception $e) {
            $this->addError('holderName', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.create-account-form')
            ->layout('layouts.app', ['title' => 'Nouveau Compte']);
    }
}
