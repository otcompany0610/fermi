<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Contracts;

interface XmlRendererInterface
{
    public function render(string $view, array $data): string;
}
