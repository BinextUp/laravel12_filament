<?php

namespace App\Models;

use Altwaireb\World\Models\City as Model;

class City extends Model
{
    //
    protected $fillable = [
        'name',
        'country_id',
        'state_id',
        'latitude',
        'longitude',        
    ];
}
