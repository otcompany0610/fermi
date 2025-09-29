<?php

namespace App\DTOs;

class MinorExpense
{
    public string $documentType = '33';

    public string $sequenceNumber;

    public string $sequenceExpirationDate;

    public string $incomeType = '01';

    public string $paymentTypeLabel;

    public int $totalPages = 1;

    public string $issuerIdentification;

    public string $issuerName;

    public string $issueDate;

    public float $exemptAmount;

    public float $totalAmount;

    public array $lines = [];
}
