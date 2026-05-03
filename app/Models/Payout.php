<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    use HasFactory, HasUuid, HasAudit;

    protected $fillable = [
        'uuid', 'reference', 'wallet_id', 'requested_by', 'processed_by',
        'amount', 'currency', 'gateway', 'account_number', 'status',
        'rejection_reason', 'gateway_response', 'approved_at', 'completed_at',
    ];

    protected $casts = [
        'gateway_response' => 'array',
        'approved_at'      => 'datetime',
        'completed_at'     => 'datetime',
    ];

    public function wallet()    { return $this->belongsTo(Wallet::class); }
    public function requester() { return $this->belongsTo(User::class, 'requested_by'); }
    public function processor() { return $this->belongsTo(User::class, 'processed_by'); }
}
