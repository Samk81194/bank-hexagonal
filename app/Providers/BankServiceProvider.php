<?php

namespace App\Providers;

use Domain\Repository\AccountRepositoryInterface;
use Domain\Repository\EventStoreInterface;
use Infrastructure\EventSourcing\Eloquent\EloquentEventStore;
use Infrastructure\Persistence\Eloquent\EloquentAccountRepository;
use Illuminate\Support\ServiceProvider;

class BankServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(EventStoreInterface::class, EloquentEventStore::class);
        $this->app->singleton(AccountRepositoryInterface::class, EloquentAccountRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
