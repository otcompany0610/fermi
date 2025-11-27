<?php

namespace Modules\Common\Application\Contracts;

interface ViewRendererInterface
{
    public function render(string $view, array $data): string;
}
