<?php

namespace Modules\Common\Infrastructure\Adapters;

use Illuminate\Support\Facades\Storage;
use Modules\Common\Application\Contracts\FileStorageInterface;

class StorageAdapter implements FileStorageInterface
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
