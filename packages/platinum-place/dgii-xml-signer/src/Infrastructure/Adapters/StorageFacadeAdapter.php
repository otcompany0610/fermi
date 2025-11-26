<?php

namespace PlatinumPlace\DgiiXmlSigner\Infrastructure\Services;

use Illuminate\Support\Facades\Storage;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\FileStorageInterface;

class StorageFacadeAdapter implements FileStorageInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function saveFile(string $path, string $contents): void
    {
        Storage::put($path, $contents);
    }
}
