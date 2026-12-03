<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalTimesheetCash extends Model
{
    protected $table = 'b0675_cash';

    protected $fillable = ['payer_name', 'issued_on', 'chase_on', 'late_fee', 'approved_flag', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'chase_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
