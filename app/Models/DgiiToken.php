<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DgiiToken extends Model
{
    protected $fillable = [
        'token', 'expires_at', 'issue_date', 'company_id',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'issue_date' => 'datetime',
    ];
}
