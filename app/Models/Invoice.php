<?php

namespace App\Models;

use App\Enums\InvoiceType;
use App\Enums\ModificationCode;
use App\Enums\PaymentType;
use App\Enums\TaxType;
use App\Observers\InvoiceObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy([InvoiceObserver::class])]
class Invoice extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'modification_code', 'type', 'payment_type', 'company_id',
        'date_release', 'sequence_number', 'buyer_corporate_name', 'buyer_identification',
        'sequence_due_date', 'payment_deadline', 'total_amount_taxed', 'total_taxes', 'total_amount',
        'modified_sequence_number', 'modified_date_release', 'total_itbis_retained', 'total_isr_retained',
        'buyer_is_foreigner', 'total_discounts', 'total_surcharges', 'modification_code',
    ];

    protected function casts(): array
    {
        return [
            'date_release' => 'date',
            'buyer_is_foreigner' => 'boolean',
            'sequence_due_date' => 'date',
            'payment_deadline' => 'date',
            'modified_date_release' => 'date',
            'modification_code' => ModificationCode::class,
            'payment_type' => PaymentType::class,
            'type' => InvoiceType::class,
        ];
    }

    public function lines(): HasMany
    {
        return $this->hasMany(InvoiceLine::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function xml(): HasOne
    {
        return $this->hasOne(Xml::class)->latestOfMany();
    }

    public function xmls(): HasMany
    {
        return $this->hasMany(Xml::class);
    }

    public function totalAmountTaxed1(): Attribute
    {
        return new Attribute(get: fn () => $this->lines()->where('tax_type', TaxType::itbis18)->sum('amount_taxed'));
    }

    public function totalAmountTaxed2(): Attribute
    {
        return new Attribute(get: fn () => $this->lines()->where('tax_type', TaxType::itbis16)->sum('amount_taxed'));
    }

    public function totalAmountTaxed3(): Attribute
    {
        return new Attribute(get: fn () => $this->lines()->where('tax_type', TaxType::itbis0)->sum('amount_taxed'));
    }

    public function totalExempt(): Attribute
    {
        return new Attribute(get: fn () => $this->lines()->where('tax_type', TaxType::exempt)->sum('amount_taxed'));
    }

    public function totalTaxes1(): Attribute
    {
        return new Attribute(get: fn () => $this->lines()->where('tax_type', TaxType::itbis18)->sum('taxes'));
    }

    public function totalTaxes2(): Attribute
    {
        return new Attribute(get: fn () => $this->lines()->where('tax_type', TaxType::itbis16)->sum('taxes'));
    }

    public function totalTaxes3(): Attribute
    {
        return new Attribute(get: fn () => $this->lines()->where('tax_type', TaxType::itbis0)->sum('taxes'));
    }

    public function dgiiSequenceConsumed(): Attribute
    {
        return new Attribute(get: fn () => $this->xml?->dgiiResponse?->sequence_consumed);
    }

    public function dgiiDateReceived(): Attribute
    {
        return new Attribute(get: fn () => $this->xml?->dgiiResponse?->date_received);
    }

    public function dgiiStatus(): Attribute
    {
        return new Attribute(get: fn () => $this->xml?->dgiiResponse?->status->value);
    }

    public function dgiiMessage(): Attribute
    {
        return new Attribute(get: fn () => $this->xml?->dgiiResponse?->message);
    }

    public function signatureDate(): Attribute
    {
        return new Attribute(get: fn () => $this->xml?->signature_date);
    }

    public function securityCode(): Attribute
    {
        return new Attribute(get: fn () => $this->xml?->security_code);
    }

    public function dgiiEnv(): Attribute
    {
        return new Attribute(get: fn () => $this->xml?->dgiiResponse?->env->value);
    }

    #[Scope]
    protected function current(Builder $query): void
    {
        $query->latest('id');
    }

    #[Scope]
    protected function currentForCompany(Builder $query, string $companyId, string $sequenceNumber): void
    {
        $query->where('company_id', $companyId)->where('sequence_number', $sequenceNumber)->current();
    }
}
