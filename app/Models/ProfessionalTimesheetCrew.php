<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalTimesheetCrew extends Model
{
    protected $table = 'b0675_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'station_name', 'badge_code', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
