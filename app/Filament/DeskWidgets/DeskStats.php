<?php

namespace App\Filament\DeskWidgets;

use App\Models\ConstructionEventPlannerRecord;
use App\Models\ConstructionEventPlannerParty;
use App\Models\ConstructionEventPlannerCash;
use App\Models\ConstructionEventPlannerCrew;
use App\Models\ConstructionEventPlannerSupply;
use App\Models\ConstructionEventPlannerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Construction Event Planner', (string) ConstructionEventPlannerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Construction Event Planner', (string) ConstructionEventPlannerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Crownyard', (string) ConstructionEventPlannerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Karachi', (string) ConstructionEventPlannerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Construction Event Planner', (string) ConstructionEventPlannerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Crownyard', (string) ConstructionEventPlannerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
