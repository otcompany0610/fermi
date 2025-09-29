<?php

namespace App\Rules;

use App\Models\Xml;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SequenceConsumed implements ValidationRule
{
    public function __construct(protected string $tenant) {}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $condition = Xml::sequenceConsumedForCompany($this->tenant, $value)->exists();

        if ($condition) {
            $fail(__('Sequence consumed'));
        }
    }
}
