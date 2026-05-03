<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, HasUuid, HasAudit, SoftDeletes;

    protected $fillable = [
        'uuid', 'user_id', 'first_name', 'last_name', 'birth_date', 'gender',
        'phone', 'blood_group', 'allergies', 'city', 'address',
        'emergency_name', 'emergency_phone', 'insurance_number', 'status',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'allergies'  => 'array',
    ];

    public function user()            { return $this->belongsTo(User::class); }
    public function appointments()    { return $this->hasMany(Appointment::class); }
    public function consultations()   { return $this->hasMany(Consultation::class); }
    public function teleconsultations() { return $this->hasMany(Teleconsultation::class); }
    public function prescriptions()   { return $this->hasMany(Prescription::class); }
    public function labOrders()       { return $this->hasMany(LabOrder::class); }
    public function labResults()      { return $this->hasMany(LabResult::class); }
    public function dispensations()   { return $this->hasMany(Dispensation::class); }
    public function insuranceMembers(){ return $this->hasMany(InsuranceMember::class); }
    public function invoices()        { return $this->hasMany(Invoice::class); }
    public function documents()       { return $this->hasMany(Document::class); }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
