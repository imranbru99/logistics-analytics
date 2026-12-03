<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogisticsAnalyticsParty extends Model
{
    protected $table = 'b0465_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'owner_name', 'due_on', 'window_start'];

    protected $casts = ['credit_ok' => 'boolean', 'due_on' => 'date', 'window_start' => 'datetime'];
}
