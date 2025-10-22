<?php

namespace PlatinumPlace\DgiiXmlSigner\Services;

use PlatinumPlace\DgiiXmlSigner\Adapters\DgiiAdapter;

class DgiiService
{
    /**
     * Create a new class instance.
     */
    public function __construct(protected DgiiAdapter $adapter)
    {
        //
    }
}
