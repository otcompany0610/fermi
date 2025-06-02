<?php

namespace App\Services;

use Filament\Notifications\Notification;

class FilamentService
{
    public function showProcessNotification(\Closure $closure, ?string $message = null): void
    {
        try {
            $closure();

            Notification::make()
                ->title($message ?? __('Success'))
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title($e->getMessage())
                ->danger()
                ->send();
        }
    }
}
