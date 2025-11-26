<?php

namespace PlatinumPlace\DgiiXmlSigner\Infrastructure\Adapters;

use Illuminate\Support\Facades\Cache;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\CacheManagerInterface;

class LaravelCacheAdapter implements CacheManagerInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function get(string $key)
    {
        return Cache::get($key);
    }

    public function put(string $key, mixed $value, float $seconds = 0): bool
    {
        return Cache::put($key, $value, $seconds);
    }

    public function forget(string $key): bool
    {
        return Cache::forget($key);
    }

    public function has(string $key): bool
    {
        return Cache::has($key);
    }
}
