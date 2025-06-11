<?php

namespace App\Enums;

use App\Models\Whitelist;

enum Model: string
{
    //    case USER = 'user';

    case COMPANY = 'company';

    case INVOICE = 'invoice';

    //    case INVOICE_LINE = 'invoice-line';

    case XML = 'xml';

    case CERT = 'cert';

    //    case DGII_TOKEN = 'dgii-token';
    //
    //    case DGII_RESPONSE = 'dgii-response';

    case WHITELIST = 'whitelist';

    public function getLabel(): string
    {
        return match ($this) {
            //            self::USER => __('User'),
            self::COMPANY => __('Company'),
            self::INVOICE => __('Invoice'),
            //            self::INVOICE_LINE => __('Invoice Line'),
            self::XML => __('XML'),
            self::CERT => __('Certificate'),
            //            self::DGII_TOKEN => __('DGII Token'),
            //            self::DGII_RESPONSE => __('DGII Response'),
            self::WHITELIST => __('Whitelist'),
        };
    }
}
