<?php

namespace App\Models;

use App\Enums\Env;
use App\Models\Company\Cert;
use Filament\Models\Contracts\HasCurrentTenantLabel;
use Http\Discovery\Exception\NotFoundException;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model implements HasCurrentTenantLabel
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'name', 'identification', 'corporate_name', 'address',
        'dgii_env', 'auto_send_dgii', 'logo',
    ];

    protected $casts = [
        'dgii_env' => Env::class,
        'auto_send_dgii' => 'boolean',
    ];

    public function cert(): HasOne
    {
        return $this->hasOne(Cert::class)->latestOfMany();
    }

    public function certs(): HasMany
    {
        return $this->hasMany(Cert::class);
    }

    public function activeCert(): Attribute
    {
        return new Attribute(get: fn() => $this->certs()->active()->firstOrFail());
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function whitelists(): HasMany
    {
        return $this->hasMany(Whitelist::class);
    }

    public function getCurrentTenantLabel(): string
    {
        return __('In use');
    }
}
