<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreValidasiLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'entitas' => ['required', 'string', 'in:lokasi_donor,stok_darah,riwayat_donor'],
            'entitas_id' => ['required', 'integer'],
            'aksi' => ['required', 'string', 'in:disetujui,diperbaiki,dihapus'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'divalidasi_oleh' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
