<?php

namespace Modules\DgiiXmlSigner\Application\Services;

use Modules\DgiiXmlSigner\Application\Contracts\SignManagerInterface;
use Modules\DgiiXmlSigner\Application\DTOs\AnecfDTO;
use Modules\DgiiXmlSigner\Application\DTOs\CertificateSignerDTO;
use Modules\DgiiXmlSigner\Application\UseCases\GenerateAnecfXmlUseCase;
use Modules\DgiiXmlSigner\Application\UseCases\SignXmlUseCase;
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
