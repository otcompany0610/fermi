<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DgiiToken extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'token', 'expires_at', 'issue_date', 'company_id',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'issue_date' => 'datetime',
    ];
}
