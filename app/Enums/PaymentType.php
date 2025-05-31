<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentType: int implements HasLabel
{
    case cash = 1;

    case credit = 2;

    case free = 3;

    public function getLabel(): string
    {
        return match ($this) {
            self::cash => __('Cash'),
            self::credit => __('Credit'),
            self::free => __('Free'),
        };
    }
}
