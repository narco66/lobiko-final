<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LabOrder extends Model
{
    use HasFactory, HasUuid, HasAudit, SoftDeletes;

    protected $fillable = [
        'uuid', 'number', 'patient_id', 'medecin_id', 'structure_id',
        'consultation_id', 'teleconsultation_id',
        'analyses', 'priority', 'status', 'clinical_info', 'notes',
        'received_at', 'completed_at',
    ];

    protected $casts = [
        'analyses'     => 'array',
        'received_at'  => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function patient()          { return $this->belongsTo(Patient::class); }
    public function medecin()          { return $this->belongsTo(Medecin::class); }
    public function structure()        { return $this->belongsTo(Structure::class); }
    public function consultation()     { return $this->belongsTo(Consultation::class); }
    public function teleconsultation() { return $this->belongsTo(Teleconsultation::class); }
    public function results()          { return $this->hasMany(LabResult::class); }
}
