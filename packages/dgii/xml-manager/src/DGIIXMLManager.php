<?php

namespace DGII\XML;

use Illuminate\Support\Facades\Facade;

class DGIIXMLManager extends Facade
{
    public static function getFacadeAccessor(): string
    {
        return XMLManager::class;
    }
}
