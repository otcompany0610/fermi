<?php

namespace Modules\Customers\Infrastructure\Persistence\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Modules\Customers\Infrastructure\Persistence\Observers\CustomerTypeObserver;

#[ObservedBy([CustomerTypeObserver::class])]
class CustomerType extends BaseModel
{
    protected $fillable = [
        'id', 'name',
        'created_by', 'updated_by', 'deleted_by',
    ];
}
