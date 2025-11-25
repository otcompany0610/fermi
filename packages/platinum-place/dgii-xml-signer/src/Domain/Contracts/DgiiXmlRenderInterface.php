<?php

namespace PlatinumPlace\DgiiXmlSigner\Domain\Contracts;

interface DgiiXmlRenderInterface
{
    public function renderEcfXml(array $data): string;
}
