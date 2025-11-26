<?php

namespace PlatinumPlace\DgiiXmlSigner\Application\Contracts;

interface XmlSignerInterface
{
    public function sign(string $certStore, string $password, string $xml): string;
}
