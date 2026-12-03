<?php

namespace App\Filament\DeskWidgets;

use App\Models\LogisticsAnalyticsRecord;
use App\Models\LogisticsAnalyticsParty;
use App\Models\LogisticsAnalyticsCash;
use App\Models\LogisticsAnalyticsCrew;
use App\Models\LogisticsAnalyticsSupply;
use App\Models\LogisticsAnalyticsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Logistics Analytics', (string) LogisticsAnalyticsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Logistics Analytics', (string) LogisticsAnalyticsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Quietline', (string) LogisticsAnalyticsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Colombo', (string) LogisticsAnalyticsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Logistics Analytics', (string) LogisticsAnalyticsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quietline', (string) LogisticsAnalyticsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'LKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
