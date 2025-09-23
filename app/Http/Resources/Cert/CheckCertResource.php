<?php

namespace App\Http\Resources\Cert;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CheckCertResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'due_date' => date('Y-m-d', strtotime($this->due_date)),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
