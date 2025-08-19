<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyEnergy extends Model
{
    protected $fillable = [
        'monday',
        'tuesday',
        'wednesday',
        'thursday',
        'friday',
        'saturday',
        'sunday',
    ];
}
