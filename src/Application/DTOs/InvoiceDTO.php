<?php

namespace Application\DTOs;

use Application\Collections\InvoiceLineCollection;

readonly class InvoiceDTO
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public string $sequenceNumber,
        public string $dateRelease,
        public string|int $paymentType,

        public float $totalAmountTaxed,

        public ?float $totalAmountTaxed1,
        public ?float $totalAmountTaxed2,
        public ?float $totalAmountTaxed3,

        public float $totalTaxes,

        public ?float $totalTaxes1,
        public ?float $totalTaxes2,
        public ?float $totalTaxes3,

        public ?float $totalExempt,

        public float $totalAmount,

        public InvoiceLineCollection $lines,

        public ?string $sequenceDueDate = null,

        public ?string $paymentDeadline = null,

        public ?bool $buyerIsForeigner = false,

        public ?float $totalItbisRetained = null,
        public ?float $totalIsrRetained = null,

        public ?float $totalDiscounts = null,
        public ?float $totalSurcharges = null,

        public ?string $modifiedSequenceNumber = null,
        public ?string $modifiedDateRelease = null,
        public ?string $modificationCode = null,
    ) {
        //
    }
}
