<?php

namespace Dgii\Infrastructure\Persistence\Models;

use App\Models\BaseModel;
use Dgii\Infrastructure\Persistence\Observers\DgiiInvoiceResponseStatusObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([DgiiInvoiceResponseStatusObserver::class])]
class DgiiInvoiceResponseStatus extends BaseModel
{
    protected $fillable = [
        'id', 'name',
        'created_by', 'updated_by', 'deleted_by',
    ];
}
