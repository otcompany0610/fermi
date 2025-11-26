<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Services;

use PlatinumPlace\DgiiXmlSigner\Application\Contracts\SignManagerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\AnecfDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\CertificateSignerDTO;
use PlatinumPlace\DgiiXmlSigner\Application\UseCases\GenerateAnecfXmlUseCase;
use PlatinumPlace\DgiiXmlSigner\Application\UseCases\SignXmlUseCase;
use Throwable;

class SignManagerService implements SignManagerInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected GenerateAnecfXmlUseCase $generateAnecfXmlUseCase,
        protected SignXmlUseCase $signXmlUseCase,
    ) {
        //
    }

    /**
     * @throws Throwable
     */
    public function signXml(CertificateSignerDTO $certificateSignerDTO, string $xmlContent): string
    {
        return $this->signXmlUseCase->execute($certificateSignerDTO, $xmlContent);
    }

    /**
     * @throws Throwable
     */
    public function signAnecf(AnecfDTO $anecfDTO, CertificateSignerDTO $certificateSignerDTO): string
    {
        $xmlContent = $this->generateAnecfXmlUseCase->execute($anecfDTO);

        return $this->signXmlUseCase->execute($certificateSignerDTO, $xmlContent);
    }
}
