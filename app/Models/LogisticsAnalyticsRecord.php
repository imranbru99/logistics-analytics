<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogisticsAnalyticsRecord extends Model
{
    protected $table = 'b0465_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'reference_code', 'priority_band', 'renewal_on'];

    protected $casts = ['delivered' => 'boolean', 'renewal_on' => 'date'];
}
