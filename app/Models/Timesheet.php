<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timesheet extends Model
{
    protected $fillable = [
        'calendar_id',
        'user_id',
        'day_in',
        'day_out',
        'type',
    ];

    public function calendar(){
        return $this->belongsTo(Calendar::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
