<?php

namespace Modules\Dgii\Infrastructure\Persistence\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Modules\Dgii\Infrastructure\Persistence\Observers\DgiiInvoiceResponseStatusObserver;
use Modules\Dgii\Infrastructure\Persistence\Observers\DgiiInvoiceTypeObserver;

#[ObservedBy([DgiiInvoiceResponseStatusObserver::class])]
class DgiiInvoiceResponseStatus extends BaseModel
{
    protected $fillable = [
    'id', 'name',
    'created_by', 'updated_by', 'deleted_by',
];
}
