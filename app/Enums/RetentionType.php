<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum RetentionType: int implements HasLabel
{
    case retention = 1;

    case perception = 2;

    public function getLabel(): string
    {
        return match ($this) {
            self::retention => __('Retention'),
            self::perception => __('Perception'),
        };
    }
}
