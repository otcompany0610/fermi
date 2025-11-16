<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    App\Providers\Filament\CompanyPanelProvider::class,
    App\Providers\PassportServiceProvider::class,

    \App\Infrastructure\Dgii\Providers\AppServiceProvider::class,
];
