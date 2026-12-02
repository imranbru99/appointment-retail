<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentRetailRecord extends Model
{
    protected $table = 'b0058_record';

    protected $fillable = ['visit_title', 'booked_for', 'duration_min', 'visit_state', 'reminder_sent', 'floor_note'];

    protected $casts = ['booked_for' => 'datetime', 'reminder_sent' => 'boolean'];
}
