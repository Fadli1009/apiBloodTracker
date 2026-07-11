<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResponDonorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'permintaan_id' => $this->permintaan_id,
            'pendonor_id' => $this->pendonor_id,
            'status' => $this->status,
            'pendonor' => new UserResource($this->whenLoaded('pendonor')),
            'created_at' => $this->created_at,
        ];
    }
}
