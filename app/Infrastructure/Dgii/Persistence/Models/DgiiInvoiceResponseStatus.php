<?php

namespace App\Infrastructure\Dgii\Persistence\Models;

use App\Infrastructure\Dgii\Persistence\Observers\DgiiInvoiceResponseStatusObserver;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([DgiiInvoiceResponseStatusObserver::class])]
class DgiiInvoiceResponseStatus extends BaseModel
{
    protected $fillable = [
        'id', 'name',
        'created_by', 'updated_by', 'deleted_by',
    ];
}
