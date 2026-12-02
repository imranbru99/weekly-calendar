<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeekEvent extends Model
{
    protected $table = 'week_events';

    protected $fillable = ['weekday', 'title', 'time_word', 'out'];

    protected $casts = ['out' => 'boolean'];
}
