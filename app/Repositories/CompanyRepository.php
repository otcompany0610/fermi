<?php

namespace App\Repositories;

use App\Models\Cert;
use App\Models\Company;
use Http\Discovery\Exception\NotFoundException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CompanyRepository extends BaseRepository
{
    public function __construct(Company $model)
    {
        parent::__construct($model);
    }

    public function getById(int|string $id, ?array $relations = [], ?bool $onlyTrashed = false): ?Model
    {
        $this->validateId($id);

        return parent::getById($id, $relations, $onlyTrashed);
    }

    public function update(int|string $id, array $data): Model
    {
        $this->validateId($id);

        return parent::update($id, $data);
    }

    public function validateId(string $id): void
    {
        if (!Str::isUuid($id)) {
            throw new NotFoundException(__('Not Found.'));
        }
    }
}
