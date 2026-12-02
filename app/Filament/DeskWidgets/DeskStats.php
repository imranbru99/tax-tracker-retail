<?php

namespace App\Filament\DeskWidgets;

use App\Models\TaxTrackerRetailRecord;
use App\Models\TaxTrackerRetailParty;
use App\Models\TaxTrackerRetailCash;
use App\Models\TaxTrackerRetailCrew;
use App\Models\TaxTrackerRetailSupply;
use App\Models\TaxTrackerRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Tax Tracker Retail', (string) TaxTrackerRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Tax Tracker Retail', (string) TaxTrackerRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live party rows')->color('primary'),            Stat::make('Money · Pebblelane', (string) TaxTrackerRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Bangkok', (string) TaxTrackerRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Tax Tracker Retail', (string) TaxTrackerRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pebblelane', (string) TaxTrackerRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'THB') . ' · live diary rows')->color('primary'),
        ];
    }
}
