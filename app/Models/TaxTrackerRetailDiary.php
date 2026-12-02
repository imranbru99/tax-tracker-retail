<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxTrackerRetailDiary extends Model
{
    protected $table = 'b0042_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'witness_name', 'attachment_ref', 'cost_impact'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
