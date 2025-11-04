<?php

namespace Modules\Xml\Application\UseCases;

use Exception;
use Modules\Xml\Infrastructure\Adapters\OpenSslAdapter;
use Modules\Xml\Infrastructure\Adapters\XmlDsigAdapter;

class SignXmlUseCase
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected OpenSslAdapter $openSslAdapter,
        protected XmlDsigAdapter $xmlDsigAdapter
    )
    {
        //
    }

    /**
     * @throws \Exception
     */
    public function handle(string $certContent, string $certPassword, string $xmlContent): string
    {
        if (!$this->openSslAdapter->validateCert($certContent, $certPassword)) {
            throw new Exception('Invalid certificate');
        }

        return $this->xmlDsigAdapter->signXml($certContent, $certPassword, $xmlContent);
    }
}
