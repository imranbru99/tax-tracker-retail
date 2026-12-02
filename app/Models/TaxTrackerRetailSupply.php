<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerRetailSupply extends Model
{
    protected $table = 'b0042_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'lead_days', 'next_delivery', 'preferred'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean'];
}
