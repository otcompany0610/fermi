<?php

namespace PlatinumPlace\DgiiXmlSigner\Services;

class CertificateService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function isValidP12Certificate(string $certStore, string $password): bool
    {
        try {
            return openssl_pkcs12_read($certStore, $certs, $password);
        } catch (\Exception $e) {
            return false;
        }
    }
}
