<?php

namespace App\Filament\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EnvOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $stats = [];

        $company = Filament::getTenant();

        if ($company->dgii_env) {
            $stats[] = Stat::make(__('DGII services environment'), $company->dgii_env->value);

            $stats[] = Stat::make(__('DGII auto send'), $company->auto_send_dgii ? __('Yes') : __('No'));
        }

        return $stats;
    }
}
