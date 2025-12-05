<?php

namespace App\Models;

use App\Observers\CustomerObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy([CustomerObserver::class])]
class Customer extends BaseModel
{
    protected $fillable = [
        'identification', 'name', 'address',
        'is_foreign',
        'created_by', 'updated_by', 'deleted_by',
    ];
}
