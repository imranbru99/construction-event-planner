<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionEventPlannerRecord extends Model
{
    protected $table = 'b0279_record';

    protected $fillable = ['job_code', 'site_name', 'cost_to_date', 'safe_to_work', 'window_start', 'renewal_on'];

    protected $casts = ['cost_to_date' => 'decimal:2', 'safe_to_work' => 'boolean', 'window_start' => 'datetime', 'renewal_on' => 'date'];
}
