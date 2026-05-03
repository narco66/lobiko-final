<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prescription extends Model
{
    use HasFactory, HasUuid, HasAudit, SoftDeletes;

    protected $fillable = [
        'uuid', 'number', 'patient_id', 'medecin_id',
        'consultation_id', 'teleconsultation_id',
        'status', 'notes', 'valid_until', 'dispensed_at',
    ];

    protected $casts = [
        'valid_until'  => 'date',
        'dispensed_at' => 'datetime',
    ];

    public function patient()           { return $this->belongsTo(Patient::class); }
    public function medecin()           { return $this->belongsTo(Medecin::class); }
    public function consultation()      { return $this->belongsTo(Consultation::class); }
    public function teleconsultation()  { return $this->belongsTo(Teleconsultation::class); }
    public function items()             { return $this->hasMany(PrescriptionItem::class); }
    public function dispensations()     { return $this->hasMany(Dispensation::class); }
    public function documents()         { return $this->morphMany(Document::class, 'documentable'); }
}
