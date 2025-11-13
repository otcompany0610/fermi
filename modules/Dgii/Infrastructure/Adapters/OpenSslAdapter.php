<?php

namespace Modules\Dgii\Infrastructure\Adapters;

use Exception;

class OpenSslAdapter
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * @throws Exception
     */
    public function validateCert(string $certStore, string $password): bool
    {
        try {
            return openssl_pkcs12_read($certStore, $certs, $password);
        } catch (Exception $e) {
            return false;
        }
    }
}
