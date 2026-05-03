<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasAudit;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Structure extends Model
{
    use HasFactory, HasUuid, HasAudit, HasStatus, SoftDeletes;

    protected $fillable = [
        'uuid', 'user_id', 'name', 'type', 'registration_number',
        'phone', 'email', 'city', 'address', 'description', 'status', 'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function user()             { return $this->belongsTo(User::class); }
    public function medecins()         { return $this->hasMany(Medecin::class); }
    public function appointments()     { return $this->hasMany(Appointment::class); }
    public function labOrders()        { return $this->hasMany(LabOrder::class); }
    public function labResults()       { return $this->hasMany(LabResult::class); }
    public function dispensations()    { return $this->hasMany(Dispensation::class); }
    public function insuranceMembers() { return $this->hasMany(InsuranceMember::class); }
    public function invoices()         { return $this->hasMany(Invoice::class); }
    public function agentAssignments() { return $this->morphMany(AgentAssignment::class, 'assignable'); }
}
