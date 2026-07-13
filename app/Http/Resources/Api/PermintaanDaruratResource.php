<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermintaanDaruratResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'organization_id' => $this->organization_id,
            'dibuat_oleh' => $this->dibuat_oleh,
            'golongan_darah' => $this->golongan_darah,
            'lokasi_id' => $this->lokasi_id,
            'jumlah_dibutuhkan' => $this->jumlah_dibutuhkan,
            'batas_waktu' => $this->batas_waktu,
            'status' => $this->status,
            'judul' => $this->judul,
            'tujuan' => $this->tujuan,
            'kontak' => $this->kontak,
            'deskripsi' => $this->deskripsi,
            'pembuat' => new UserResource($this->whenLoaded('dibuatOleh')),
            'golongan_darah_detail' => new GolonganDarahResource($this->whenLoaded('golonganDarah')),
            'lokasi' => new LokasiDonorResource($this->whenLoaded('lokasiDonor')),
            'organization' => new OrganizationResource($this->whenLoaded('organization')),
            'respon' => ResponDonorResource::collection($this->whenLoaded('responDonor')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
