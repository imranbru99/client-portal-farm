<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientPortalFarmRecord;
use App\Models\ClientPortalFarmParty;
use App\Models\ClientPortalFarmCash;
use App\Models\ClientPortalFarmCrew;
use App\Models\ClientPortalFarmSupply;
use App\Models\ClientPortalFarmDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Client Portal Farm', (string) ClientPortalFarmRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Client Portal Farm', (string) ClientPortalFarmParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Pioneerpost', (string) ClientPortalFarmCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) ClientPortalFarmCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Client Portal Farm', (string) ClientPortalFarmSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pioneerpost', (string) ClientPortalFarmDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
