<?php

namespace PlatinumPlace\DgiiXmlSigner\Services;

use Exception;
use PlatinumPlace\DgiiXmlSigner\Helpers\SignManager;

class SignManagerService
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
    public function signXml(string $certContent, string $certPassword, string $xmlContent): string
    {
        if( ! $this->validateCert($certContent, $certPassword)){
            throw new Exception('Invalid certificate');
        }

        return new SignManager()->sing($certContent, $certPassword, $xmlContent);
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
