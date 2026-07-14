<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StokDarahResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'organization_id' => $this->organization_id,
            'golongan_darah_kode' => $this->golongan_darah_kode,
            'lokasi_id' => $this->lokasi_id,
            'jumlah' => $this->jumlah,
            'golongan_darah' => new GolonganDarahResource($this->whenLoaded('golonganDarah')),
            'lokasi_donor' => new LokasiDonorResource($this->whenLoaded('lokasiDonor')),
            'organization' => new OrganizationResource($this->whenLoaded('organization')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
