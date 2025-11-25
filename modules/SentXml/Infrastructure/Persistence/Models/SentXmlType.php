<?php

namespace Modules\SentXml\Infrastructure\Persistence\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Infrastructure\Persistence\Observers\DgiiEnvironmentObserver;
use Modules\SentXml\Infrastructure\Persistence\Observers\SentXmlTypeObserver;

#[ObservedBy([SentXmlTypeObserver::class])]
class SentXmlType extends BaseModel
{
    protected $fillable = [
        'id', 'name',
        'created_by', 'updated_by', 'deleted_by',
    ];
}
