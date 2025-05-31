<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cert extends Model
{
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
}
