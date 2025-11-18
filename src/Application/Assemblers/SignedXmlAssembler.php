<?php

namespace Application\Assemblers;

use Application\DTOs\SignedXmlDTO;
use Illuminate\Support\Str;
use Infrastructure\Adapters\SimpleXmlAdapter;

class SignedXmlAssembler
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected SimpleXmlAdapter $simpleXmlAdapter
    ) {
        //
    }

    public function fromSignedXml(string $signedXml, string $companyId, ?string $filename = null): SignedXmlDTO
    {
        $this->simpleXmlAdapter->loadData($signedXml);

        $xmlPath = 'companies/'.$companyId.'/xmls/'.Str::uuid().'/'.$filename.'.xml';
        \Storage::put($xmlPath, $signedXml);

        return new SignedXmlDTO(
            $signedXml,
            $xmlPath,
            $this->simpleXmlAdapter->getSecurityCode(),
            $this->simpleXmlAdapter->getSignatureDate(),
        );
    }
}
