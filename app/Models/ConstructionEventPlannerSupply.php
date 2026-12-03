<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionEventPlannerSupply extends Model
{
    protected $table = 'b0279_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'lead_days', 'contact_name', 'warehouse_name', 'tax_number'];

    protected $casts = [];
}
