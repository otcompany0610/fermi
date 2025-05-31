<?php

namespace App\Models;

use App\Observers\DgiiResponseObserver;
use DGII\API\Env;
use DGII\API\Status;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;

#[ObservedBy([DgiiResponseObserver::class])]
class DgiiResponse extends Model
{
    protected $fillable = [
        'response', 'track_id', 'env', 'status',
        'sequence_consumed', 'date_received', 'xml_id',
    ];

    protected $casts = [
        'response' => 'array',
        'status' => Status::class,
        'env' => Env::class,
    ];

    public function xml(): BelongsTo
    {
        return $this->belongsTo(Xml::class);
    }

    protected function responseView(): Attribute
    {
        if (! is_array($this->response)) {
            $this->response = [$this->response];
        }

        $response = array_filter($this->response, static function ($value) {
            return $value !== null && $value !== [];
        });

        return new Attribute(
            get: fn () => Arr::dot($response)
        );
    }
}
