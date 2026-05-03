<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommissionRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'type', 'entity_type', 'entity_id',
        'platform_rate', 'provider_rate', 'is_active', 'valid_from', 'valid_until',
    ];

    protected $casts = [
        'platform_rate' => 'float',
        'provider_rate' => 'float',
        'is_active'     => 'boolean',
        'valid_from'    => 'date',
        'valid_until'   => 'date',
    ];

    public function revenueSharings() { return $this->hasMany(RevenueSharing::class); }
}
