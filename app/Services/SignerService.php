<?php

namespace App\Services;

use App\Models\Cert;
use DGII\Signer\DGIISigner;
use Http\Discovery\Exception\NotFoundException;

class SignerService
{
    /**
     * @throws \Exception
     */
    public function signXML(Cert $cert, string $xml)
    {
        if (\Storage::missing($cert->cert_path)) {
            throw new NotFoundException(__('Cert not found.'));
        }

        $certStore = \Storage::get($cert->cert_path);
        $password = $cert->password;

        return DGIISigner::sing($certStore, $password, $xml);
    }
}
