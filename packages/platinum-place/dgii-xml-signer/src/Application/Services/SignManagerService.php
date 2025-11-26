<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Services;

use App\Repositories\CertRepository;
use DGII\Signer\DGIISigner;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\XmlSignerInterface;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\AnecfDTO;
use PlatinumPlace\DgiiXmlSigner\Application\DTOs\SignXmlDTO;
use PlatinumPlace\DgiiXmlSigner\Application\Contracts\SignManagerInterface;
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
        protected SignXmlUseCase          $signXmlUseCase,
    )
    {
        //
    }

    /**
     * @throws Throwable
     */
    public function signXml(SignXmlDTO $signXmlDTO, string $xmlContent): string
    {
        return $this->signXmlUseCase->execute($signXmlDTO, $xmlContent);
    }

    /**
     * @throws Throwable
     */
    public function signAnecf(AnecfDTO $anecfDTO, SignXmlDTO $signXmlDTO): string
    {
        $xmlContent = $this->generateAnecfXmlUseCase->execute($anecfDTO);

        return $this->signXmlUseCase->execute($signXmlDTO, $xmlContent);
    }
}
