<?php

namespace Modules\Customers\Infrastructure\Persistence\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customers\Infrastructure\Persistence\Observers\CustomerObserver;

#[ObservedBy([CustomerObserver::class])]
class Customer extends BaseModel
{
    protected $fillable = [
        'identification', 'corporate_name', 'address', 'customer_type_id',
        'created_by', 'updated_by', 'deleted_by',
    ];

    public function customerType(): BelongsTo
    {
        return $this->belongsTo(CustomerType::class);
    }
}
