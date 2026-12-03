<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfessionalTimesheetParty extends Model
{
    protected $table = 'b0675_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'location_name', 'approved_flag', 'external_ref'];

    protected $casts = ['approved_flag' => 'boolean'];
}
