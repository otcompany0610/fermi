<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Contracts;

interface FileStorageInterface
{
    public function saveFile(string $path, string $contents): void;
}
