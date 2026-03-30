<?php

use App\Livewire\Dashboard;
use App\Livewire\CreateAccountForm;
use App\Livewire\DepositForm;
use App\Livewire\TransferForm;
use App\Livewire\AccountDetail;
use Illuminate\Support\Facades\Route;

Route::get('/', Dashboard::class)->name('dashboard');
Route::get('/accounts/create', CreateAccountForm::class)->name('accounts.create');
Route::get('/accounts/{accountId}', AccountDetail::class)->name('accounts.show');
Route::get('/accounts/{accountId}/deposit', DepositForm::class)->name('accounts.deposit');
Route::get('/accounts/{fromAccountId}/transfer', TransferForm::class)->name('accounts.transfer');
