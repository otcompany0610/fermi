<?php

namespace Modules\Common\Infrastructure\Adapters;

use Modules\Common\Application\Contracts\ViewRendererInterface;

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
