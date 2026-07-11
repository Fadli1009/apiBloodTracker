<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RiwayatDonorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pendonor_id' => $this->pendonor_id,
            'lokasi_id' => $this->lokasi_id,
            'tanggal_donor' => $this->tanggal_donor,
            'volume_ml' => $this->volume_ml,
            'nomor_sertifikat' => $this->nomor_sertifikat,
            'dicatat_oleh' => $this->dicatat_oleh,
            'status_validasi' => $this->status_validasi,
            'pendonor' => new UserResource($this->whenLoaded('pendonor')),
            'lokasi' => new LokasiDonorResource($this->whenLoaded('lokasiDonor')),
            'pencatat' => new UserResource($this->whenLoaded('dicatatOleh')),
            'created_at' => $this->created_at,
        ];
    }
}
