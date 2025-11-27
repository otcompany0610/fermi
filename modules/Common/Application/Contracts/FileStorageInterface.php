<?php

namespace Modules\Common\Application\Contracts;

interface FileStorageInterface
{
    public function saveFile(string $path, string $contents): void;
}
