<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LokasiDonorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'organization_id' => $this->organization_id,
            'nama' => $this->nama,
            'alamat' => $this->alamat,
            'kota' => $this->kota,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'telepon' => $this->telepon,
            'jam_operasional' => $this->jam_operasional,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
