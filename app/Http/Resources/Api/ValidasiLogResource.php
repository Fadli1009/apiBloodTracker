<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ValidasiLogResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'entitas' => $this->entitas,
            'entitas_id' => $this->entitas_id,
            'aksi' => $this->aksi,
            'catatan' => $this->catatan,
            'divalidasi_oleh' => $this->divalidasi_oleh,
            'validator' => new UserResource($this->whenLoaded('divalidasiOleh')),
            'created_at' => $this->created_at,
        ];
    }
}
