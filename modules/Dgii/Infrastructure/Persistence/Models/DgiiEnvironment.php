<?php

namespace Modules\Dgii\Infrastructure\Persistence\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Modules\Dgii\Infrastructure\Persistence\Observers\DgiiEnvironmentObserver;
use Modules\Dgii\Infrastructure\Persistence\Observers\DgiiInvoiceResponseObserver;

#[ObservedBy([DgiiEnvironmentObserver::class])]
class DgiiEnvironment extends BaseModel
{
    protected $fillable = [
        'id', 'name',
        'created_by', 'updated_by', 'deleted_by',
    ];
}
