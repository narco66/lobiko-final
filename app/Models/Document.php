<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $fillable = [
        'uuid', 'patient_id', 'uploaded_by', 'type', 'title',
        'file_path', 'mime_type', 'file_size', 'documentable_type', 'documentable_id', 'description',
    ];

    public function patient()       { return $this->belongsTo(Patient::class); }
    public function uploader()      { return $this->belongsTo(User::class, 'uploaded_by'); }
    public function documentable()  { return $this->morphTo(); }
}
