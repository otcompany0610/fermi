<?php

namespace Domain\Enums;

enum InvoiceTypeEnum: int
{
    case FISCAL_INVOICE = 31;

    case CONSUME_INVOICE = 32;

    case DEBIT_NOTE = 33;

    case CREDIT_NOTE = 34;

    case ELECTRONIC_PURCHASES = 41;

    case MINOR_EXPENSE = 43;

    case SPECIAL_REGIME = 44;

    case ELECTRONIC_GOVERNMENT = 45;

    case ELECTRONIC_EXPORTS = 46;

    case ELECTRONIC_FOREIGN_PAYMENTS = 47;
}
