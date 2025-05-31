<?php

namespace App\Traits\Imports;

use Illuminate\Support\Collection;

trait FiltersTrait
{
    public static function filterCollection(Collection $collection)
    {
        $headers = collect($collection->first());
        $collection_with_headers = $collection->slice(1)->map(function ($row) use ($headers) {
            return collect(array_combine($headers->toArray(), $row->toArray()));
        });

        return $collection_with_headers->map(function ($collection) {
            return $collection->filter(function ($value) {
                return $value !== '#e';
            });
        });
    }
}
