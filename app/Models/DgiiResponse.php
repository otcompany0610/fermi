<?php

namespace App\Models;

use App\Enums\Env;
use App\Enums\Status;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;

class DgiiResponse extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'response',
        'track_id',
        'env',
        'status',
        'sequence_consumed',
        'date_received',
        'xml_id',
    ];

    protected $casts = [
        'response' => 'array',
        'status' => Status::class,
        'env' => Env::class,
        'date_received' => 'datetime',
    ];

    public function xml(): BelongsTo
    {
        return $this->belongsTo(Xml::class);
    }

    protected function responseView(): Attribute
    {
        return new Attribute(
            get: function () {
                if (empty($this?->response)) {
                    return [''];
                }

                if (! is_array($this->response)) {
                    $this->response = [$this->response];
                }

                $response = array_filter($this->response, static function ($value) {
                    return $value !== null && $value !== [];
                });

                return Arr::dot($response);
            }
        );
    }

    protected function message(): Attribute
    {
        return new Attribute(
            get: function () {
                if (! empty($this?->response['response'])) {
                    return $this?->response['response'];
                }

                if (empty($this?->response['mensajes']) && empty($this?->response['mensaje'])) {
                    return '';
                }

                $array = $this?->response['mensaje'] ?? $this?->response['mensajes'];

                return implode(' ', array_column($array, 'valor'));
            }
        );
    }
}
