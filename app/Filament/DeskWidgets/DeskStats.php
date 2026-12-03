<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalTimesheetRecord;
use App\Models\ProfessionalTimesheetParty;
use App\Models\ProfessionalTimesheetCash;
use App\Models\ProfessionalTimesheetCrew;
use App\Models\ProfessionalTimesheetSupply;
use App\Models\ProfessionalTimesheetDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Timesheet', (string) ProfessionalTimesheetRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Timesheet', (string) ProfessionalTimesheetParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live party rows')->color('primary'),            Stat::make('Money · Swiftfield', (string) ProfessionalTimesheetCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lagos', (string) ProfessionalTimesheetCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Timesheet', (string) ProfessionalTimesheetSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Swiftfield', (string) ProfessionalTimesheetDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live diary rows')->color('primary'),
        ];
    }
}
