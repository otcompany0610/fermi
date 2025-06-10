<?php

namespace App\Repositories;

use App\Models\Cert;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserRepository extends BaseRepository
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function setModelsPermissions(User|Model $user, array $permissions)
    {
        foreach ($permissions as $model => $permission) {
            $user->syncPermissions();
        }
    }
}
