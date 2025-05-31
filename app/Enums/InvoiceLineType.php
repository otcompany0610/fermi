<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum InvoiceLineType: int implements HasLabel
{
    case good = 1;

    case service = 2;

    public function getLabel(): string
    {
        return match ($this) {
            self::good => __('Good'),
            self::service => __('Service'),
        };
    }
}
