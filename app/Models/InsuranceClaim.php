<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InsuranceClaim extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid', 'number', 'insurance_member_id', 'patient_id', 'structure_id',
        'claim_type', 'total_amount', 'covered_amount', 'patient_amount',
        'status', 'justification', 'rejection_reason', 'attachments',
        'reviewed_at', 'paid_at',
    ];

    protected $casts = [
        'attachments' => 'array',
        'reviewed_at' => 'datetime',
        'paid_at'     => 'datetime',
    ];

    public function insuranceMember() { return $this->belongsTo(InsuranceMember::class); }
    public function patient()         { return $this->belongsTo(Patient::class); }
    public function structure()       { return $this->belongsTo(Structure::class); }
}
