<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    App\Providers\Filament\CompanyPanelProvider::class,
    App\Providers\PassportServiceProvider::class,

    /**
     * Modules
     */
    \Modules\Customers\Infrastructure\Providers\AppServiceProvider::class,
    \Modules\Companies\Infrastructure\Providers\AppServiceProvider::class,
    \Modules\ReceivedXml\Infrastructure\Providers\AppServiceProvider::class,
    \Modules\SentXml\Infrastructure\Providers\AppServiceProvider::class,
    \Modules\Cancellations\Infrastructure\Providers\AppServiceProvider::class,
];
