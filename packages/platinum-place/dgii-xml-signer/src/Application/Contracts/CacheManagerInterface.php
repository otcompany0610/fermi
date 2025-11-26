<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Contracts;

interface CacheManagerInterface
{
    public function get(string $key);

    public function put(string $key, mixed $value, float $seconds = 0): bool;

    public function forget(string $key): bool;

    public function has(string $key): bool;
}
