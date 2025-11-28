<?php

namespace App\Enums;

enum Env: string
{
    use HasNameLookup;

    case testecf = 'Pre-Certificación';

    case certecf = 'Certificación';

    case ecf = 'Producción';
}
