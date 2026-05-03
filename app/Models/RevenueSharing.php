<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RevenueSharing extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid', 'payment_id', 'commission_rule_id', 'provider_type', 'provider_id',
        'gross_amount', 'platform_rate', 'platform_amount', 'provider_amount',
        'status', 'transferred_at',
    ];

    protected $casts = [
        'platform_rate'  => 'float',
        'transferred_at' => 'datetime',
    ];

    public function payment()        { return $this->belongsTo(Payment::class); }
    public function commissionRule() { return $this->belongsTo(CommissionRule::class); }
    public function provider()       { return $this->morphTo('provider'); }
}
