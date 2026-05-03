<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dispensation extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid', 'prescription_id', 'patient_id', 'structure_id', 'dispensed_by',
        'status', 'items_dispensed', 'total_amount', 'notes', 'dispensed_at',
    ];

    protected $casts = [
        'items_dispensed' => 'array',
        'dispensed_at'    => 'datetime',
    ];

    public function prescription()  { return $this->belongsTo(Prescription::class); }
    public function patient()       { return $this->belongsTo(Patient::class); }
    public function structure()     { return $this->belongsTo(Structure::class); }
    public function dispenser()     { return $this->belongsTo(User::class, 'dispensed_by'); }
}
