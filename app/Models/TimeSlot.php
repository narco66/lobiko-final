<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'medecin_id', 'date', 'start_time', 'end_time', 'type', 'is_booked',
    ];

    protected $casts = [
        'date'      => 'date',
        'is_booked' => 'boolean',
    ];

    public function medecin()     { return $this->belongsTo(Medecin::class); }
    public function appointment() { return $this->hasOne(Appointment::class); }
}
