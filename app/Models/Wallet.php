<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid', 'user_id', 'balance', 'pending_balance', 'currency', 'status',
    ];

    public function user()         { return $this->belongsTo(User::class); }
    public function transactions() { return $this->hasMany(WalletTransaction::class); }
    public function payouts()      { return $this->hasMany(Payout::class); }

    public function credit(int $amount, string $description, Model $transactionable, string $reference = null): void
    {
        $before = $this->balance;
        $this->increment('balance', $amount);
        $this->transactions()->create([
            'uuid'              => \Str::uuid(),
            'type'              => 'credit',
            'amount'            => $amount,
            'balance_before'    => $before,
            'balance_after'     => $this->balance,
            'description'       => $description,
            'reference'         => $reference,
            'transactionable_type' => get_class($transactionable),
            'transactionable_id'   => $transactionable->getKey(),
        ]);
    }

    public function debit(int $amount, string $description, Model $transactionable, string $reference = null): void
    {
        $before = $this->balance;
        $this->decrement('balance', $amount);
        $this->transactions()->create([
            'uuid'              => \Str::uuid(),
            'type'              => 'debit',
            'amount'            => $amount,
            'balance_before'    => $before,
            'balance_after'     => $this->balance,
            'description'       => $description,
            'reference'         => $reference,
            'transactionable_type' => get_class($transactionable),
            'transactionable_id'   => $transactionable->getKey(),
        ]);
    }
}
