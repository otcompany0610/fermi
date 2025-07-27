<?php

namespace App\Models;

use Http\Discovery\Exception\NotFoundException;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cert extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'cert_path', 'password', 'due_date', 'company_id',
    ];

    protected $hidden = [
        'password',
        'cert_path',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'password' => 'encrypted',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function content(): Attribute
    {
        return new Attribute(get: function () {
            if (\Storage::missing($this->cert_path)) {
                throw new NotFoundException(__('Cert not found.'));
            }

            return \Storage::get($this->cert_path);
        });
    }

    #[Scope]
    protected function forCompany(Builder $query, string $companyId): void
    {
        $query->where('company_id', $companyId);
    }

    #[Scope]
    protected function current(Builder $query): void
    {
        $query->latest('id')->where('due_date', '>=', now());
    }

    #[Scope]
    protected function currentForCompany(Builder $query, string $companyId): void
    {
        $query->forCompany($companyId)->current();
    }
}
