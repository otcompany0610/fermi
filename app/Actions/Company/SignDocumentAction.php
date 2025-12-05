<?php

namespace App\Actions\Company;

use App\Helpers\SignManager;
use App\Models\Company;

class SignDocumentAction
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function handle(Company $company, string $document): string
    {
        $cert = $company->activeCert;

        return new SignManager()->sing($cert->content, $cert->password, $document);
    }
}
