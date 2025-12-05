<?php

namespace App\Services\Cancellations;

use App\Actions\Cancellations\Anecf\PrepareAnecfRequestAction;
use App\Actions\Cancellations\Anecf\PrepareAnecfXmlAction;
use App\Actions\Company\SignDocumentAction;
use App\Models\Company;

class AnecfService
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        protected PrepareAnecfRequestAction $prepareAnecfRequestAction,
        protected PrepareAnecfXmlAction     $prepareAnecfXmlAction,
        protected SignDocumentAction        $signDocumentAction,
    )
    {
        //
    }

    public function createAnecf(Company $company, array $data)
    {
        $validatedRequest = $this->prepareAnecfRequestAction->handle($company, $data);
        $xmlContent = $this->prepareAnecfXmlAction->handle($validatedRequest);

        $signedXml = $this->signDocumentAction->handle($company, $xmlContent);

        dd($xmlContent);
    }
}
