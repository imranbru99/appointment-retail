<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentRetailSupply extends Model
{
    protected $table = 'b0058_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'lead_days', 'contract_until', 'supply_note', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
