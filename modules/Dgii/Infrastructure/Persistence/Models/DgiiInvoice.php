<?php

namespace Modules\Dgii\Infrastructure\Persistence\Models;

use App\Models\BaseModel;
use App\Models\Catalog\ConstructionType;
use App\Models\Cert;
use App\Models\Company;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Dgii\Infrastructure\Persistence\Observers\DgiiInvoiceObserver;

#[ObservedBy([DgiiInvoiceObserver::class])]
class DgiiInvoice extends BaseModel
{
    use HasUlids;

    protected $fillable = [
        'track_id', 'dgii_invoice_type_id', 'company_id', 'cert_id',
        'dgii_qr_url', 'external_sign', 'signed_xml_path', 'integral_signed_xml_path',
        'security_code', 'signature_date', 'sequence_number', 'request',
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
            'request' => 'array',
        ];
    }

    /**
     * Get the columns that should receive a unique identifier.
     *
     * @return array<int, string>
     */
    public function uniqueIds(): array
    {
        return ['track_id'];
    }

    public function dgiiInvoiceType(): BelongsTo
    {
        return $this->belongsTo(DgiiInvoiceType::class, 'dgii_invoice_type_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function cert(): BelongsTo
    {
        return $this->belongsTo(Cert::class, 'cert_id');
    }

    public function dgiiInvoiceResponses(): HasMany
    {
        return $this->hasMany(DgiiInvoiceResponse::class, 'dgii_invoice_id');
    }

    public function dgiiInvoiceResponse(): HasOne
    {
        return $this->hasOne(DgiiInvoiceResponse::class, 'dgii_invoice_id')->latestOfMany();
    }
}
