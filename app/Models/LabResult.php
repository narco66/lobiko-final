<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabResult extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid', 'lab_order_id', 'patient_id', 'structure_id',
        'analysis_name', 'result_value', 'unit', 'reference_range', 'flag',
        'interpretation', 'status', 'file_path', 'validated_by',
        'validated_at', 'delivered_at',
    ];

    protected $casts = [
        'validated_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function labOrder()    { return $this->belongsTo(LabOrder::class); }
    public function patient()     { return $this->belongsTo(Patient::class); }
    public function structure()   { return $this->belongsTo(Structure::class); }
    public function validator()   { return $this->belongsTo(User::class, 'validated_by'); }
    public function documents()   { return $this->morphMany(Document::class, 'documentable'); }
}
