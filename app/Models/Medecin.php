<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasAudit;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medecin extends Model
{
    use HasFactory, HasUuid, HasAudit, HasStatus, SoftDeletes;

    protected $fillable = [
        'uuid', 'user_id', 'structure_id', 'first_name', 'last_name', 'specialty',
        'license_number', 'phone', 'city', 'address', 'bio',
        'consultation_fee', 'teleconsultation_fee', 'status', 'is_available', 'approved_at',
    ];

    protected $casts = [
        'consultation_fee'     => 'integer',
        'teleconsultation_fee' => 'integer',
        'is_available'         => 'boolean',
        'approved_at'          => 'datetime',
    ];

    public function user()             { return $this->belongsTo(User::class); }
    public function structure()        { return $this->belongsTo(Structure::class); }
    public function timeSlots()        { return $this->hasMany(TimeSlot::class); }
    public function appointments()     { return $this->hasMany(Appointment::class); }
    public function consultations()    { return $this->hasMany(Consultation::class); }
    public function teleconsultations(){ return $this->hasMany(Teleconsultation::class); }
    public function prescriptions()    { return $this->hasMany(Prescription::class); }
    public function labOrders()        { return $this->hasMany(LabOrder::class); }
    public function invoices()         { return $this->hasMany(Invoice::class); }
    public function agentAssignments() { return $this->morphMany(AgentAssignment::class, 'assignable'); }

    public function getFullNameAttribute(): string
    {
        return "Dr. {$this->first_name} {$this->last_name}";
    }
}
