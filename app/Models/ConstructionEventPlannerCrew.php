<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionEventPlannerCrew extends Model
{
    protected $table = 'b0279_crew';

    protected $fillable = ['phone_no', 'station_name', 'skill_name', 'language_name', 'shift_name', 'hourly_rate'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
