<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum XmlType: int implements HasLabel
{
    case generic = 1;

    case ecf = 2;

    case acecf = 3;

    case rfce = 4;

    case arecf = 5;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::generic => __('Generic'),
            self::ecf => __('Electronic Tax Receipt'),
            self::acecf => __('Commercial Approval'),
            self::rfce => __('Electronic Consumption Invoice Summary'),
            self::arecf => __('Receipt Acknowledgment'),
        };
    }
}
