<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogisticsAnalyticsSupply extends Model
{
    protected $table = 'b0465_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'next_delivery', 'min_order', 'supply_note'];

    protected $casts = ['next_delivery' => 'date'];
}
