<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teleconsultation extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid', 'appointment_id', 'patient_id', 'medecin_id',
        'room_token', 'provider', 'room_url', 'status',
        'chief_complaint', 'diagnosis', 'treatment_plan', 'notes', 'duration_minutes',
        'patient_joined_at', 'medecin_joined_at', 'started_at', 'ended_at',
    ];

    protected $casts = [
        'patient_joined_at' => 'datetime',
        'medecin_joined_at' => 'datetime',
        'started_at'        => 'datetime',
        'ended_at'          => 'datetime',
    ];

    public function appointment()  { return $this->belongsTo(Appointment::class); }
    public function patient()      { return $this->belongsTo(Patient::class); }
    public function medecin()      { return $this->belongsTo(Medecin::class); }
    public function prescriptions(){ return $this->hasMany(Prescription::class); }
    public function labOrders()    { return $this->hasMany(LabOrder::class); }
    public function documents()    { return $this->morphMany(Document::class, 'documentable'); }
}
