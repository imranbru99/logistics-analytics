<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogisticsAnalyticsCrew extends Model
{
    protected $table = 'b0465_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'review_on', 'crew_note', 'emergency_name'];

    protected $casts = ['review_on' => 'date'];
}
