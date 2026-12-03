<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogisticsAnalyticsDiary extends Model
{
    protected $table = 'b0465_diary';

    protected $fillable = ['entry_title', 'happened_on', 'location_name', 'follow_up_on', 'witness_name', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date'];
}
