<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseManagerParty extends Model
{
    protected $table = 'b0960_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'priority_band', 'location_name', 'balance_due'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
