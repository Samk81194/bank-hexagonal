<?php

namespace App\Livewire;

use Domain\Repository\EventStoreInterface;
use Domain\Event\MoneyDeposited;
use Domain\Event\MoneyWithdrawn;
use Livewire\Component;

class SpendingAnalytics extends Component
{
    public string $accountId;
    public array $stats = [];
    public float $totalIn = 0;
    public float $totalOut = 0;

    public function mount(string $accountId, EventStoreInterface $eventStore)
    {
        $this->accountId = $accountId;
        $events = $eventStore->getEventsFor($accountId);

        $categories = [];

        foreach ($events as $event) {
            if ($event instanceof MoneyDeposited) {
                $amount = $event->getPayload()['amount'];
                $this->totalIn += $amount;
                $cat = $event->getPayload()['category'] ?? 'DEPOT';
                $categories[$cat] = ($categories[$cat] ?? 0) + $amount;
            } elseif ($event instanceof MoneyWithdrawn) {
                $amount = $event->getPayload()['amount'];
                $this->totalOut += $amount;
                $cat = $event->getPayload()['category'] ?? 'AUTRE';
                $categories[$cat] = ($categories[$cat] ?? 0) + $amount;
            }
        }

        // Format for UI
        foreach ($categories as $name => $total) {
            $this->stats[] = [
                'name' => $name,
                'total' => $total,
                'percentage' => ($this->totalIn + $this->totalOut) > 0 ? ($total / ($this->totalIn + $this->totalOut)) * 100 : 0,
                'color' => $this->getCategoryColor($name),
            ];
        }

        usort($this->stats, fn($a, $b) => $b['total'] <=> $a['total']);
    }

    public function render()
    {
        return view('livewire.spending-analytics');
    }

    private function getCategoryColor(string $category): string
    {
        return match($category) {
            'ALIMENTATION' => 'bg-amber-500',
            'LOYER' => 'bg-emerald-500',
            'TRANSPORTS' => 'bg-sky-500',
            'LOISIRS' => 'bg-purple-500',
            'SALAIRE' => 'bg-teal-400',
            default => 'bg-slate-400'
        };
    }
}
