<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ModificationCode: int implements HasLabel
{
    case cancellation = 1;

    case amountCorrection = 2;

    case textCorrection = 3;

    case contingency = 4;

    case referencingConsume = 5;

    public function getLabel(): string
    {
        return match ($this) {
            self::cancellation => __('Cancellation'),
            self::amountCorrection => __('Amount correction'),
            self::textCorrection => __('Text correction'),
            self::contingency => __('Contingency'),
            self::referencingConsume => __('Referencing consume invoice'),
        };
    }
}
