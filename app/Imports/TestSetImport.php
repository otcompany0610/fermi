<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithConditionalSheets;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TestSetImport implements WithMultipleSheets
{
    use WithConditionalSheets;

    public function __construct(protected string $tenant) {}

    public function sheets(): array
    {
        return [
            new TestSetEcfImport($this->tenant),
        ];
    }

    public function conditionalSheets(): array
    {
        return [
            0 => new TestSetEcfImport($this->tenant),
        ];
    }
}
