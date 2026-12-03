<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseManagerDiary extends Model
{
    protected $table = 'b0960_diary';

    protected $fillable = ['entry_title', 'happened_on', 'severity', 'witness_name', 'cost_impact', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2'];
}
