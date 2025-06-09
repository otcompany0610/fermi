<?php

namespace App\Enums;

enum Model: string
{
    case USER = 'user';

    case COMPANY = 'company';

    case INVOICE = 'invoice';

    case INVOICE_LINE = 'invoice_line';

    case XML = 'xml';

    case CERT = 'cert';

    case DGII_TOKEN = 'dgii_token';

    case DGII_RESPONSE = 'dgii_response';
}
