<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InsuranceMember extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid', 'patient_id', 'structure_id', 'member_number', 'plan_name',
        'coverage_percent', 'annual_limit', 'used_amount', 'valid_from', 'valid_until', 'status',
    ];

    protected $casts = [
        'valid_from'  => 'date',
        'valid_until' => 'date',
    ];

    public function patient()   { return $this->belongsTo(Patient::class); }
    public function structure() { return $this->belongsTo(Structure::class); }
    public function claims()    { return $this->hasMany(InsuranceClaim::class); }
}
