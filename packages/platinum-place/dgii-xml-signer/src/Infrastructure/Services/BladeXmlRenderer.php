<?php

namespace PlatinumPlace\DgiiXmlSigner\Infrastructure\Services;

use PlatinumPlace\DgiiXmlSigner\Application\Contracts\XmlRendererInterface;

class BladeXmlRenderer implements XmlRendererInterface
{
    /**
     * @throws \Throwable
     */
    public function render(string $view, array $data): string
    {
        return view($view, $data)->render();
    }
}
