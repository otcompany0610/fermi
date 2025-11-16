<?php

namespace App\Infrastructure\Dgii\Persistence\Models;

use App\Infrastructure\Dgii\Persistence\Observers\DgiiEnvironmentObserver;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([DgiiEnvironmentObserver::class])]
class DgiiEnvironment extends BaseModel
{
    protected $fillable = [
        'id', 'name',
        'created_by', 'updated_by', 'deleted_by',
    ];
}
