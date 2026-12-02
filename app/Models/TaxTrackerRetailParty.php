<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerRetailParty extends Model
{
    protected $table = 'b0042_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'due_on', 'quantity_count'];

    protected $casts = ['due_on' => 'date'];
}
