<?php

namespace App\Validation\Invoice;

use App\Enums\InvoiceType;
use Illuminate\Validation\Validator;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class ValidateBuyerIdentificationCase1
{
    /**
     * @throws NotFoundExceptionInterface
     * @throws ContainerExceptionInterface
     */
    public function __invoke(Validator $validator): void
    {
        $attribute = 'buyer_identification';
        $buyerIdentification = request()->get('buyer_identification');
        $sequenceNumber = request()->get('sequence_number');
        $modifiedSequenceNumber = request()->get('modified_sequence_number');
        $totalAmount = request()->get('total_amount');

        $condition1 = !$buyerIdentification;

        $condition2 = $sequenceNumber && (
                str_starts_with($sequenceNumber, 'E' . InvoiceType::fiscalInvoice->value) ||
                str_starts_with($sequenceNumber, 'E' . InvoiceType::electronicPurchases->value)
            );

        $condition3 = $modifiedSequenceNumber && (
            str_starts_with($modifiedSequenceNumber, 'E' . InvoiceType::consumeInvoice->value)
            );

        $condition4 = $totalAmount && (
                $totalAmount >= config('dgii.rules.fc_limit')
            );

        if ($condition1 && $condition2 && $condition3 && $condition4) {
            $validator->errors()->add(
                $attribute,
                'Si el e-CF tipo 33 y tipo 34 modifica un e-CF tipo 32 con monto total ≥ DOP$250,000.00 se debe identificar el RNC Comprador. '
            );
        }
    }
}
