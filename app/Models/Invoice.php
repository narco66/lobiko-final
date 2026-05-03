<?php

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\HasAudit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory, HasUuid, HasAudit, SoftDeletes;

    protected $fillable = [
        'uuid', 'number', 'patient_id', 'medecin_id', 'structure_id', 'appointment_id',
        'subtotal', 'discount', 'insurance_coverage', 'total', 'amount_paid', 'amount_due',
        'currency', 'status', 'notes', 'due_date', 'sent_at', 'paid_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'sent_at'  => 'datetime',
        'paid_at'  => 'datetime',
    ];

    public function patient()     { return $this->belongsTo(Patient::class); }
    public function medecin()     { return $this->belongsTo(Medecin::class); }
    public function structure()   { return $this->belongsTo(Structure::class); }
    public function appointment() { return $this->belongsTo(Appointment::class); }
    public function items()       { return $this->hasMany(InvoiceItem::class); }
    public function payments()    { return $this->morphMany(Payment::class, 'payable'); }
}
