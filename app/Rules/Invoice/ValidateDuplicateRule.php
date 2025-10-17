<?php

namespace App\Rules\Invoice;

use App\Models\Invoice;
use App\Models\Xml;
use Closure;
use DGII\API\Status;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Builder;

class ValidateDuplicateRule implements ValidationRule
{
    public function __construct(protected string $tenant)
    {
    }

    /**
     * Run the validation rule.
     *
     * @param \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (
            Xml::where('sequence_number', $value)
                ->where('company_id', $this->tenant)
                ->whereHas('dgiiResponses', function (Builder $query) {
                    $query
                        ->where('status', Status::state1)
                        ->whereNull('track_id');
                })
                ->exists()
        ) {
            $fail('En espera de respuesta del servicio.');
        }
    }
}
