<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid', 'wallet_id', 'type', 'amount', 'balance_before', 'balance_after',
        'description', 'reference', 'transactionable_type', 'transactionable_id',
    ];

    public function wallet()          { return $this->belongsTo(Wallet::class); }
    public function transactionable() { return $this->morphTo(); }
}
