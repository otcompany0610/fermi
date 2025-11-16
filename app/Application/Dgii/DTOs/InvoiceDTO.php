<?php

namespace App\Application\Dgii\DTOs;

use App\Application\Dgii\Collections\InvoiceLineCollection;
use Illuminate\Support\Collection;

readonly class InvoiceDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string     $sequenceNumber,
        public string     $dateRelease,
        public string     $sequenceDueDate,
        public string|int $paymentType,

        public string     $buyerIdentification,
        public string     $buyerCorporateName,

        public float      $totalAmountTaxed,
        public float      $totalTaxes,
        public float      $totalAmount,

        public InvoiceLineCollection $lines,

        public ?string    $paymentDeadline = null,

        public ?bool      $buyerIsForeigner = false,

        public ?float     $totalItbisRetained = null,
        public ?float     $totalIsrRetained = null,

        public ?float     $totalDiscounts = null,
        public ?float     $totalSurcharges = null,

        public ?string    $modifiedSequenceNumber = null,
        public ?string    $modifiedDateRelease = null,
        public ?string    $modificationCode = null,
    )
    {
        //
    }
}
