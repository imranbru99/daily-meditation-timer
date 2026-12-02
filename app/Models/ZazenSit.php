<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZazenSit extends Model
{
    protected $table = 'zazen_sits';

    protected $fillable = ['sit_label', 'sat_on', 'minutes', 'hall_name', 'stayed', 'posture', 'note'];

    protected $casts = ['sat_on' => 'date', 'stayed' => 'boolean'];
}
