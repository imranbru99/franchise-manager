<?php

namespace App\Filament\DeskWidgets;

use App\Models\FranchiseManagerRecord;
use App\Models\FranchiseManagerParty;
use App\Models\FranchiseManagerCash;
use App\Models\FranchiseManagerCrew;
use App\Models\FranchiseManagerSupply;
use App\Models\FranchiseManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Franchise Manager', (string) FranchiseManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Franchise Manager', (string) FranchiseManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Summitwest', (string) FranchiseManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) FranchiseManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Franchise Manager', (string) FranchiseManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Summitwest', (string) FranchiseManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}
