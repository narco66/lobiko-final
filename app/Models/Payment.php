<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory, HasUuid, HasAudit;

    protected $fillable = [
        'uuid', 'reference', 'payer_id', 'payable_type', 'payable_id',
        'amount', 'currency', 'gateway', 'gateway_reference', 'gateway_status',
        'status', 'gateway_response', 'failure_reason', 'paid_at', 'refunded_at',
    ];

    protected $casts = [
        'gateway_response' => 'array',
        'paid_at'          => 'datetime',
        'refunded_at'      => 'datetime',
    ];

    public function payer()          { return $this->belongsTo(User::class, 'payer_id'); }
    public function payable()        { return $this->morphTo(); }
    public function revenueSharing() { return $this->hasOne(RevenueSharing::class); }
}
