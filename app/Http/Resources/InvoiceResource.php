<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this?->id,
            'sequence_number' => $this?->sequence_number,
            'sequence_due_date' => $this?->sequence_due_date,
            'date_release' => $this?->date_release,
            'buyer_corporate_name' => $this?->buyer_corporate_name,
            'buyer_identification' => $this?->buyer_identification,
            'buyer_is_foreigner' => $this?->buyer_is_foreigner,
            'type' => $this?->type?->getLabel(),
            'total_amount_taxed' => $this?->total_amount_taxed,
            'total_taxes' => $this?->total_taxes,
            'total_amount' => $this?->total_amount,
            'total_itbis_retained' => $this?->total_itbis_retained,
            'total_isr_retained' => $this?->total_isr_retained,
            'total_discounts' => $this?->total_discounts,
            'total_surcharges' => $this?->total_surcharges,
            'modification_code' => $this?->modification_code?->getLabel(),
            'modified_sequence_number' => $this?->modified_sequence_number,
            'modified_date_release' => $this?->modified_date_release,
            'payment_deadline' => $this?->payment_deadline,
            'payment_type' => $this?->payment_type?->getLabel(),
            'security_code' => $this?->security_code,
            'signature_date' => $this?->signature_date,
            'dgii_sequence_consumed' => $this?->dgii_sequence_consumed,
            'dgii_date_received' => $this?->dgii_date_received,
            'dgii_status' => $this?->dgii_status?->getLabel(),
            'dgii_message' => $this?->dgii_message,
            'dgii_qr_url' => $this?->dgii_qr_url,
        ];
    }
}
