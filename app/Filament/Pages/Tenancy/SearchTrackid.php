<?php

namespace App\Filament\Pages\Tenancy;

use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class SearchTrackid extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.tenancy.search-trackid';

    public static function canAccess(): bool
    {
        return auth()->user()->isAdmin();
    }

    public static function getNavigationLabel(): string
    {
        return __('Search').' '.__('Track id');
    }

    public function getHeading(): string
    {
        return __('Search').' '.__('Track id');
    }

    public function getTitle(): string|Htmlable
    {
        return __('Search').' '.__('Track id');
    }

    public static function getNavigationGroup(): string
    {
        return __('API');
    }
}
