<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionEventPlannerCash extends Model
{
    protected $table = 'b0279_cash';

    protected $fillable = ['payer_name', 'reference_code', 'chase_on', 'receipt_sent', 'late_fee', 'money_note'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
