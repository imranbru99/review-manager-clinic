<?php

namespace App\Filament\DeskWidgets;

use App\Models\ReviewManagerClinicRecord;
use App\Models\ReviewManagerClinicParty;
use App\Models\ReviewManagerClinicCash;
use App\Models\ReviewManagerClinicCrew;
use App\Models\ReviewManagerClinicSupply;
use App\Models\ReviewManagerClinicDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Review Manager Clinic', (string) ReviewManagerClinicRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Review Manager Clinic', (string) ReviewManagerClinicParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanternandco', (string) ReviewManagerClinicCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) ReviewManagerClinicCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Review Manager Clinic', (string) ReviewManagerClinicSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanternandco', (string) ReviewManagerClinicDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
