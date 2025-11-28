<?php

namespace App\Enums;

trait HasNameLookup
{
    public static function fromName(string $name): ?self
    {
        return array_find(self::cases(), fn ($case) => $case->name === $name);
    }
}
