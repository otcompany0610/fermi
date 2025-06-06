<?php

namespace App\Repositories;

use App\Models\Cert;
use App\Models\Xml;
use Http\Discovery\Exception\NotFoundException;

class CertRepository extends BaseRepository
{
    public function __construct(Cert $model)
    {
        parent::__construct($model);
    }

    public function getCert(string $companyId): Cert
    {
        $cert = Cert::latest('id')
            ->where('due_date', '>=', now())
            ->where('company_id', $companyId)
            ->get()
            ?->first();

        if (! $cert) {
            throw new NotFoundException(__('Expired certificate'));
        }

        return $cert;
    }
}
