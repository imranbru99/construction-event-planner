<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionEventPlannerDiary extends Model
{
    protected $table = 'b0279_diary';

    protected $fillable = ['owner_name', 'entry_body', 'severity', 'attachment_ref', 'cost_impact', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}
