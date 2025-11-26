<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\DTOs;

use App\Repositories\CertRepository;
use DGII\Signer\DGIISigner;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\AnecfDTO;

readonly class SignXmlDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $certStore,
        public string $password,
    )
    {
        //
    }
}
