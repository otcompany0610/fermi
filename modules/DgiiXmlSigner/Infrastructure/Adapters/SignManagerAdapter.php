<?php

namespace Modules\DgiiXmlSigner\Infrastructure\Adapters;

use Modules\DgiiXmlSigner\Application\Contracts\XmlSignerInterface;
use Modules\DgiiXmlSigner\Infrastructure\Helpers\SignManager;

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
