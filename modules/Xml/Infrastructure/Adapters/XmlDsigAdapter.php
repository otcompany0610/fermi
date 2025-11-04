<?php

namespace Modules\Xml\Infrastructure\Adapters;

use Modules\Xml\Infrastructure\Helpers\SignManager;

class XmlDsigAdapter
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function signXml(string $certContent, string $certPassword, string $xmlContent): string
    {
        return new SignManager()->sing($certContent, $certPassword, $xmlContent);
    }
}
