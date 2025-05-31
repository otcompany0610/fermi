<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TaxType: int implements HasLabel
{
    case nonBillable = 0;

    case itbis18 = 1;

    case itbis16 = 2;

    case itbis0 = 3;

    case exempt = 4;

    public function getLabel(): string
    {
        return match ($this) {
            self::nonBillable => __('Non billable'),
            self::itbis18 => __('ITBIS 1 (18%)'),
            self::itbis16 => __('ITBIS 2 (16%)'),
            self::itbis0 => __('ITBIS 3 (0%)'),
            self::exempt => __('Exempt (E)'),
        };
    }
}
