<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseManagerRecord extends Model
{
    protected $table = 'b0960_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'desk_note', 'balance_due', 'condition_note'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'balance_due' => 'decimal:2'];
}
