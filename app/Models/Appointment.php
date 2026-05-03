<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasFactory, HasUuid, HasAudit, SoftDeletes;

    protected $fillable = [
        'uuid', 'patient_id', 'medecin_id', 'structure_id', 'time_slot_id',
        'scheduled_at', 'type', 'status', 'notes',
        'cancellation_reason', 'confirmed_at', 'cancelled_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function patient()          { return $this->belongsTo(Patient::class); }
    public function medecin()          { return $this->belongsTo(Medecin::class); }
    public function structure()        { return $this->belongsTo(Structure::class); }
    public function timeSlot()         { return $this->belongsTo(TimeSlot::class); }
    public function consultation()     { return $this->hasOne(Consultation::class); }
    public function teleconsultation() { return $this->hasOne(Teleconsultation::class); }
    public function invoice()          { return $this->hasOne(Invoice::class); }
    public function payments()         { return $this->morphMany(Payment::class, 'payable'); }
}
