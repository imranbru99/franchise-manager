<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseManagerCash extends Model
{
    protected $table = 'b0960_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'tax_amount', 'late_fee', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
