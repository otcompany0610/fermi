<?php

namespace App\Filament\Pages\Tenancy;

use Filament\Pages\Page;

class Info extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.tenancy.info';

    public static function canAccess(): bool
    {
        return auth()->user()->isAdmin();
    }

    public static function getNavigationLabel(): string
    {
        return __('Details');
    }

    public function getHeading(): string
    {
        return __('Details');
    }
}
