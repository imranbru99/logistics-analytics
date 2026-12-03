<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogisticsAnalyticsCash extends Model
{
    protected $table = 'b0465_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'tax_amount', 'money_state', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
