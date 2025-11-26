<?php

namespace PlatinumPlace\DgiiXmlSigner\Infrastructure\Adapters;

use PlatinumPlace\DgiiXmlSigner\Application\Contracts\XmlSignerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\UseCases\SignManagerService;
use PlatinumPlace\DgiiXmlSigner\Infrastructure\Helpers\SignManager;

class SignManagerAdapter implements XmlSignerInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function sign(string $certStore, string $password, string $xml): string
    {
        return new SignManager()->sing($certStore, $password, $xml);
    }
}
