<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalTimesheetSupply extends Model
{
    protected $table = 'b0675_supply';

    protected $fillable = ['item_name', 'pack_qty', 'lead_days', 'min_order', 'quality_ok', 'supply_note'];

    protected $casts = ['quality_ok' => 'boolean'];
}
