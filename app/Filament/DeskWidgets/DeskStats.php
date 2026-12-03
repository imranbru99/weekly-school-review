<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeeklySchoolReviewRecord;
use App\Models\WeeklySchoolReviewParty;
use App\Models\WeeklySchoolReviewCash;
use App\Models\WeeklySchoolReviewCrew;
use App\Models\WeeklySchoolReviewSupply;
use App\Models\WeeklySchoolReviewDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Weekly School Review', (string) WeeklySchoolReviewRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Weekly School Review', (string) WeeklySchoolReviewParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live party rows')->color('primary'),            Stat::make('Money · Pioneerroom', (string) WeeklySchoolReviewCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mumbai', (string) WeeklySchoolReviewCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Weekly School Review', (string) WeeklySchoolReviewSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pioneerroom', (string) WeeklySchoolReviewDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'INR') . ' · live diary rows')->color('primary'),
        ];
    }
}
