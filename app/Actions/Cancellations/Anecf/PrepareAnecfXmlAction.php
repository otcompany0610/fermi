<?php

namespace App\Actions\Cancellations\Anecf;

use Throwable;

class PrepareAnecfXmlAction
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * @throws Throwable
     */
    public function handle(array $data): string
    {
        return view('anecf.xml', $data)->render();
    }
}
