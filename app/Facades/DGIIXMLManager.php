<?php

namespace App\Facades;

use App\Services\XMLManager;
use Illuminate\Support\Facades\Facade;

class DGIIXMLManager extends Facade
{
    public static function getFacadeAccessor(): string
    {
        return XMLManager::class;
    }
}
