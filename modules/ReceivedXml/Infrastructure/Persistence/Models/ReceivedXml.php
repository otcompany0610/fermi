<?php

namespace Modules\ReceivedXml\Infrastructure\Persistence\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Customers\Infrastructure\Persistence\Models\Customer;
use Modules\ReceivedXml\Infrastructure\Persistence\Observers\ReceivedXmlObserver;

#[ObservedBy([ReceivedXmlObserver::class])]
class ReceivedXml extends BaseModel
{
    protected $fillable = [
        'company_id', 'sender_id', 'buyer_id', 'xml_path',
        'sequence_number', 'security_code', 'signature_date',
        'created_by', 'updated_by', 'deleted_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'signature_date' => 'datetime',
        ];
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'sender_id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'buyer_id');
    }
}
