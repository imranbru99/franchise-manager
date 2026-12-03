<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FranchiseManagerCrew extends Model
{
    protected $table = 'b0960_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'hours_week', 'station_name', 'review_on'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
