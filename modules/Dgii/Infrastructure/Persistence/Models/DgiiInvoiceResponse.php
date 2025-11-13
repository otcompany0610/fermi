<?php

namespace Modules\Dgii\Infrastructure\Persistence\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Dgii\Infrastructure\Persistence\Observers\DgiiInvoiceResponseObserver;
use Modules\Dgii\Infrastructure\Persistence\Observers\DgiiInvoiceTypeObserver;

#[ObservedBy([DgiiInvoiceResponseObserver::class])]
class DgiiInvoiceResponse extends BaseModel
{
    protected $fillable = [
        'dgii_invoice_response_status_id', 'dgii_environment_id', 'dgii_invoice_id',
        'response','track_id', 'sequence_consumed', 'date_received',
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
            'response' => 'array',
        ];
    }

    public function dgiiInvoiceResponseStatus(): BelongsTo
    {
        return $this->belongsTo(DgiiInvoiceResponseStatus::class, 'dgii_invoice_response_status_id');
    }

    public function dgiiEnvironment(): BelongsTo
    {
        return $this->belongsTo(DgiiEnvironment::class, 'dgii_environment_id');
    }

    public function dgiiInvoice(): BelongsTo
    {
        return $this->belongsTo(DgiiInvoice::class, 'dgii_invoice_id');
    }
}
