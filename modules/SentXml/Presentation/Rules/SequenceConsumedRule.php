<?php

namespace Modules\SentXml\Presentation\Rules;

use App\Repositories\XmlRepository;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SequenceConsumedRule implements ValidationRule
{
    public function __construct(protected string $tenant) {}

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $condition = app(XmlRepository::class)->validateSequenceNumber($value, $this->tenant);

        if ($condition) {
            $fail(__('Sequence consumed'));
        }
    }
}
