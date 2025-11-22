<?php

namespace App\Models;

use Altwaireb\World\Models\State as Model;

class State extends Model
{
    //
    protected $fillable = [
        'name',
        'country_id',
        'latitude',
        'longitude',
    ];
}
