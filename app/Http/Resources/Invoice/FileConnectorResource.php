<?php

namespace App\Http\Resources\Invoice;

use App\Http\Resources\DgiiRequestStatusEnum;
use DGII\API\Status;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FileConnectorResource extends JsonResource
{
    public static $wrap = 'DGII';

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $voxel_status = $this?->dgii_status;
        $voxel_message = $this?->dgii_message ?? ' ';

        if ($voxel_status == Status::state4->value) {
            $voxel_status = 'Aceptada';
            $voxel_message = 'Aceptada condicionalmente: '.$voxel_message;
        } elseif ($voxel_status == Status::state3->value) {
            $voxel_status = str_replace('Aceptado', 'Aceptada', $voxel_status);
        } elseif ($voxel_status == Status::state5->value) {
            $voxel_status = str_replace('Rechazado', 'Rechazada', $voxel_status);
        }

        return [
            'ReferenciaFactura' => "FOOD-{$this->sequence_number}",
            'EstatusDGII' => $voxel_status,
            'MensajeDGII' => $voxel_message,
            'PDF' => '&&' /** route('ecf.pdf', ['id' => $this->id]) */,
        ];
    }
}
