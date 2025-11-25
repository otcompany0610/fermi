<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Services;

use PlatinumPlace\DgiiXmlSigner\Domain\Contracts\DgiiXmlRenderInterface;

class RenderXmlService implements DgiiXmlRenderInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * @throws \Throwable
     */
    public function renderEcfXml(array $data): string
    {
        $tipoECF = (int) ($data['IdDoc']['TipoeCF'] ?? 0);

        $views = [
            31 => 'ecf_31',
            32 => 'ecf_32',
            33 => 'ecf_33',
            34 => 'ecf_34',
            41 => 'ecf_41',
            43 => 'ecf_43',
            44 => 'ecf_44',
            45 => 'ecf_45',
            46 => 'ecf_46',
            47 => 'ecf_47',
        ];

        if (! isset($views[$tipoECF])) {
            throw new \Exception(__('Not Found'));
        }

        return view('dgii-xml-signer::ecf.'.$views[$tipoECF], $data)->render();
    }
}
