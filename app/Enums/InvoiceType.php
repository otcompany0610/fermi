<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum InvoiceType: int implements HasLabel
{
    case fiscalInvoice = 31;

    case consumeInvoice = 32;

    case debitNote = 33;

    case creditNote = 34;

    case electronicPurchases = 41;

    case minorExpense = 43;

    case specialRegime = 44;

    case electronicGovernment = 45;

    case electronicExports = 46;

    case electronicForeignPayments = 47;

    public function getLabel(): string
    {
        return match ($this) {
            self::fiscalInvoice => __('Fiscal invoice'),
            self::consumeInvoice => __('Consume invoice'),
            self::debitNote => __('Debit note'),
            self::creditNote => __('Credit note'),
            self::electronicPurchases => __('Electronic purchases'),
            self::minorExpense => __('Minor expense'),
            self::specialRegime => __('Special regime'),
            self::electronicGovernment => __('Electronic government'),
            self::electronicExports => __('Electronic exports'),
            self::electronicForeignPayments => __('Electronic foreign payments'),
        };
    }

    public static function getTypeFromSequenceNumber(string $sequence_number): int
    {
        return (int) substr($sequence_number, 1, 2);
    }
}
