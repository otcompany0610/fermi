<?php

namespace App\Models;

use App\Observers\CustomerTypeObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([CustomerTypeObserver::class])]
class CustomerType extends BaseModel
{
    protected $fillable = [
        'id', 'name',
        'created_by', 'updated_by', 'deleted_by',
    ];
}
