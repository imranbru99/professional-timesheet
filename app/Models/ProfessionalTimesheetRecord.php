<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalTimesheetRecord extends Model
{
    protected $table = 'b0675_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'reference_code', 'tax_amount', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
