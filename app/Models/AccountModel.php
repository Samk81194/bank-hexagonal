<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountModel extends Model
{
    protected $table = 'accounts';
    
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'holder_name',
        'iban',
        'account_number',
        'balance',
        'currency',
        'card_number',
        'cvv',
        'card_active',
        'email',
    ];
}
