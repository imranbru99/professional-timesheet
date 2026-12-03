<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalTimesheetDiary extends Model
{
    protected $table = 'b0675_diary';

    protected $fillable = ['owner_name', 'entry_body', 'severity', 'public_flag', 'next_step', 'happened_on'];

    protected $casts = ['public_flag' => 'boolean', 'happened_on' => 'date'];
}
