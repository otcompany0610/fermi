<?php

namespace Dgii\Infrastructure\Persistence\Models;

use App\Models\BaseModel;
use Dgii\Infrastructure\Persistence\Observers\DgiiInvoiceTypeObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy([DgiiInvoiceTypeObserver::class])]
class DgiiInvoiceType extends BaseModel
{
    protected $fillable = [
        'id', 'name',
        'created_by', 'updated_by', 'deleted_by',
    ];
}
