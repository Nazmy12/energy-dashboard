<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'class_name',
        'date',
        'energy_type',
        'amount',
        'remarks',
    ];
}
