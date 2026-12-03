<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseManagerSupply extends Model
{
    protected $table = 'b0960_supply';

    protected $fillable = ['supplier_name', 'item_name', 'next_delivery', 'preferred', 'quality_ok', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
