<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionEventPlannerParty extends Model
{
    protected $table = 'b0279_party';

    protected $fillable = ['account_name', 'contact_name', 'open_balance', 'account_note', 'channel_name', 'balance_due'];

    protected $casts = ['open_balance' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
