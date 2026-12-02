<?php

namespace App\Filament\DeskWidgets;

use App\Models\AppointmentRetailRecord;
use App\Models\AppointmentRetailParty;
use App\Models\AppointmentRetailCash;
use App\Models\AppointmentRetailCrew;
use App\Models\AppointmentRetailSupply;
use App\Models\AppointmentRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Appointment Retail', (string) AppointmentRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Appointment Retail', (string) AppointmentRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live party rows')->color('primary'),            Stat::make('Money · Fieldworks', (string) AppointmentRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Santiago', (string) AppointmentRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Appointment Retail', (string) AppointmentRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fieldworks', (string) AppointmentRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CLP') . ' · live diary rows')->color('primary'),
        ];
    }
}
