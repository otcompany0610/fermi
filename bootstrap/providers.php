<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    App\Providers\Filament\CompanyPanelProvider::class,
    App\Providers\PassportServiceProvider::class,

    /**
     * Modules
     */
    \Modules\Xml\Infrastructure\Providers\AppServiceProvider::class,
    \Modules\Dgii\Infrastructure\Providers\AppServiceProvider::class,
    \Modules\Customers\Infrastructure\Providers\AppServiceProvider::class,
    \Modules\ReceivedXml\Infrastructure\Providers\AppServiceProvider::class,
];
