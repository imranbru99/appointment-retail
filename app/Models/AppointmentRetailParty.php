<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentRetailParty extends Model
{
    protected $table = 'b0058_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'city_name', 'reference_code'];

    protected $casts = ['last_visit_on' => 'date'];
}
