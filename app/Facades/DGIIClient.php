<?php

namespace App\Facades;

use App\Services\Api\DgiiService;
use Illuminate\Support\Facades\Facade;

class DGIIClient extends Facade
{
    public static function getFacadeAccessor(): string
    {
        return DgiiService::class;
    }
}
