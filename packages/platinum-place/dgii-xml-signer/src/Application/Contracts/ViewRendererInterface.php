<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Contracts;

interface ViewRendererInterface
{
    public function render(string $view, array $data): string;
}
