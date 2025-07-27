<?php

namespace App\Models;

use App\Enums\XmlType;
use App\Observers\XmlObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy([XmlObserver::class])]
class Xml extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'signed_xml_path', 'security_code', 'signature_date',
        'sequence_number', 'company_id', 'type', 'cert_id',
        'invoice_id', 'external_sign', 'dgii_qr_url',
    ];

    protected $hidden = [
        'signed_xml_path',
    ];

    protected function casts(): array
    {
        return [
            'type' => XmlType::class,
            'signature_date' => 'datetime',
            'external_sign' => 'boolean',
        ];
    }

    public function dgiiResponse(): HasOne
    {
        return $this->hasOne(DgiiResponse::class)->latestOfMany();
    }

    public function dgiiResponses(): HasMany
    {
        return $this->hasMany(DgiiResponse::class);
    }

    public function cert(): BelongsTo
    {
        return $this->belongsTo(Cert::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    #[Scope]
    protected function sequenceConsumed(Builder $query): void
    {
        $query->whereHas('dgiiResponses', function (Builder $query) {
            $query->where('sequence_consumed', true);
        });
    }

    #[Scope]
    protected function sequenceConsumedForCompany(Builder $query, string $companyId, string $sequenceNumber): void
    {
        $query->where('company_id', $companyId)->where('sequence_number', $sequenceNumber)->sequenceConsumed();
    }
}
