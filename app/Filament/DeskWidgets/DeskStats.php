<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailReportGeneratorRecord;
use App\Models\RetailReportGeneratorParty;
use App\Models\RetailReportGeneratorCash;
use App\Models\RetailReportGeneratorCrew;
use App\Models\RetailReportGeneratorSupply;
use App\Models\RetailReportGeneratorDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Report Generator', (string) RetailReportGeneratorRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Report Generator', (string) RetailReportGeneratorParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live party rows')->color('primary'),            Stat::make('Money · Yarrowlane', (string) RetailReportGeneratorCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Kathmandu', (string) RetailReportGeneratorCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Report Generator', (string) RetailReportGeneratorSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Yarrowlane', (string) RetailReportGeneratorDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live diary rows')->color('primary'),
        ];
    }
}
