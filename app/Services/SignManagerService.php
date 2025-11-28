<?php

namespace App\Services;

class SignManagerService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function verifyP12(string $certStore, string $password): bool
    {
        return openssl_pkcs12_read($certStore, $certs, $password);
    }
}
