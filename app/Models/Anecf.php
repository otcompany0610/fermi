<?php

namespace App\Models;

use App\Observers\AnecfObserver;
use App\Observers\CustomerObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([AnecfObserver::class])]
class Anecf extends BaseModel
{
    protected $fillable = [
        'company_id', 'cert_id', 'xml_path',
        'created_by', 'updated_by', 'deleted_by',
    ];
}
