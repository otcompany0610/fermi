<?php

namespace App\Models;

use App\Enums\InvoiceLineType;
use App\Enums\RetentionType;
use App\Enums\TaxType;
use App\Observers\InvoiceLineObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy([InvoiceLineObserver::class])]
class InvoiceLine extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'invoice_id', 'type', 'tax_type',
        'retention_type', 'amount_taxed', 'taxes',
        'amount', 'quantity', 'name',
        'itbis_amount_retained', 'isr_amount_retained',
        'total_discounts', 'total_surcharges',
        'discounts_table', 'surcharges_table', 'unit_price',
    ];

    protected $casts = [
        'discounts_table' => 'array',
        'surcharges_table' => 'array',
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_surcharges' => 'decimal:2',
        'total_discounts' => 'decimal:2',
        'isr_amount_retained' => 'decimal:2',
        'itbis_amount_retained' => 'decimal:2',
        'amount' => 'decimal:2',
        'taxes' => 'decimal:2',
        'amount_taxed' => 'decimal:2',
        'type' => InvoiceLineType::class,
        'tax_type' => TaxType::class,
        'retention_type' => RetentionType::class,
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
