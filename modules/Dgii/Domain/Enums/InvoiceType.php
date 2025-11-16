<?php

namespace Modules\Dgii\Domain\Enums;

use Filament\Support\Contracts\HasLabel;

enum InvoiceType: int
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
}
