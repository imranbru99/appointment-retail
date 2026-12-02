<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentRetailCrew extends Model
{
    protected $table = 'b0058_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'skill_name', 'badge_code', 'language_name'];

    protected $casts = [];
}
