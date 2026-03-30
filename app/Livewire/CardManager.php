<?php

namespace App\Livewire;

use Application\UseCase\ToggleCardStatus;
use Domain\Repository\AccountRepositoryInterface;
use Livewire\Component;

class CardManager extends Component
{
    public string $accountId;
    public bool $isActive = false;
    public string $cardNumber = '**** **** **** ****';
    public string $expiry = '12/28';
    public string $holderName = '';
    public string $cardType = 'bg-card-accent';

    public function mount(string $accountId, AccountRepositoryInterface $repository)
    {
        $this->accountId = $accountId;
        $account = $repository->getById($accountId);
        
        if ($account) {
            $this->isActive = $this->getProperty($account, 'cardActive');
            $this->holderName = $this->getProperty($account, 'holderName');
            
            // Simulation of a card number if active
            if ($this->isActive) {
                $this->cardNumber = '4532 7812 9012 ' . substr($this->getProperty($account, 'id'), 0, 4);
            }
        }
    }

    public function toggle(ToggleCardStatus $useCase)
    {
        try {
            $useCase->execute($this->accountId);
            $this->isActive = !$this->isActive;
            
            if ($this->isActive) {
                $this->cardNumber = '4532 7812 9012 ' . substr($this->accountId, 0, 4);
                session()->flash('card_message', 'Carte activée avec succès !');
            } else {
                $this->cardNumber = '**** **** **** ****';
                session()->flash('card_message', 'Carte verrouillée.');
            }
        } catch (\Exception $e) {
            session()->flash('card_error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.card-manager');
    }

    private function getProperty($object, string $propertyName)
    {
        $reflector = new \ReflectionClass($object);
        $property = $reflector->getProperty($propertyName);
        $property->setAccessible(true);
        return $property->getValue($object);
    }
}
