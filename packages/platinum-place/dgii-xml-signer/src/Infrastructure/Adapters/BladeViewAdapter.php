<?php

namespace PlatinumPlace\DgiiXmlSigner\Infrastructure\Services;

use PlatinumPlace\DgiiXmlSigner\Application\Contracts\ViewRendererInterface;

class BladeViewAdapter implements ViewRendererInterface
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
    public function render(string $view, array $data): string
    {
        return view($view, $data)->render();
    }
}
