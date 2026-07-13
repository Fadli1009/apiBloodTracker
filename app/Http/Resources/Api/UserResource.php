<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role_id' => $this->role_id,
            'role' => $this->relationLoaded('role') ? $this->role?->nama : null,
            'relation_loaded' => $this->relationLoaded('role'),
            'organisasi'=> $this->organizations ? [
                'id' => $this->organizations->id,
                'nama' => $this->organizations->nama,
                'alamat' => $this->organizations->alamat,
                'no_telp' => $this->organizations->telepon,
                'status' => $this->organizations->status,
            ] : null,
        ];
    }
}
