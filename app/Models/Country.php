<?php

namespace App\Models;

use Altwaireb\World\Models\Country as Model;

class Country extends Model
{
    //
    protected $fillable = [
        'name',
        'iso2',
        'iso3',
        'numeric_code',
        'phonecode',
        'capital',
        'currency',
        'currency_name',
        'currency_symbol',
        'tld',
        'native',
        'region',
        'subregion',
        'timezones',
        'translations',
        'latitude',
        'longitude',
        'emoji',
        'emojiU',
        'flag',
        'is_active',
    ];
}
