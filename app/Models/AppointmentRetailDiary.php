<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentRetailDiary extends Model
{
    protected $table = 'b0058_diary';

    protected $fillable = ['entry_title', 'happened_at', 'entry_body', 'witness_name', 'public_flag', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
