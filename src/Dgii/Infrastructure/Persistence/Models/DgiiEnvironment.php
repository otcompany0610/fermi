<?php

namespace Dgii\Infrastructure\Persistence\Models;

use App\Models\BaseModel;
use Dgii\Infrastructure\Persistence\Observers\DgiiEnvironmentObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([DgiiEnvironmentObserver::class])]
class DgiiEnvironment extends BaseModel
{
    protected $fillable = [
        'id', 'name',
        'created_by', 'updated_by', 'deleted_by',
    ];
}
