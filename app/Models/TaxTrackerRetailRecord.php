<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerRetailRecord extends Model
{
    protected $table = 'b0042_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'sold_on', 'money_amount', 'tax_amount'];

    protected $casts = ['sold_on' => 'date', 'money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
