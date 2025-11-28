<?php

namespace App\Http\Resources\Company;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UpdatedCertResource extends JsonResource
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
            'cert' => base64_encode(\Storage::get($this->cert_path)),
            'password' => $this->password,
            'due_date' => date('Y-m-d', strtotime($this->due_date)),
            'updated_at' => $this->updated_at,
        ];
    }
}
