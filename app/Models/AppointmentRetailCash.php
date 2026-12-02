<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentRetailCash extends Model
{
    protected $table = 'b0058_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'tax_amount', 'method_name', 'reference_code'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
