<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid', 'appointment_id', 'patient_id', 'medecin_id',
        'chief_complaint', 'history', 'examination', 'diagnosis', 'treatment_plan', 'notes',
        'status', 'weight', 'height', 'blood_pressure', 'temperature', 'pulse',
        'started_at', 'ended_at',
    ];

    protected $casts = [
        'weight'     => 'float',
        'height'     => 'float',
        'started_at' => 'datetime',
        'ended_at'   => 'datetime',
    ];

    public function appointment()  { return $this->belongsTo(Appointment::class); }
    public function patient()      { return $this->belongsTo(Patient::class); }
    public function medecin()      { return $this->belongsTo(Medecin::class); }
    public function prescriptions(){ return $this->hasMany(Prescription::class); }
    public function labOrders()    { return $this->hasMany(LabOrder::class); }
    public function documents()    { return $this->morphMany(Document::class, 'documentable'); }
}
