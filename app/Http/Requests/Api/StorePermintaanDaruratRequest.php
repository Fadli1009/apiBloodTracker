<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StorePermintaanDaruratRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dibuat_oleh' => ['required', 'integer', 'exists:users,id'],
            'golongan_darah' => ['required', 'string', 'max:3', 'exists:golongan_darah,kode'],
            'lokasi_id' => ['nullable', 'integer', 'exists:lokasi_donor,id'],
            'jumlah_dibutuhkan' => ['required', 'integer', 'min:1'],
            'batas_waktu' => ['required', 'date'],
            'status' => ['sometimes', 'string', 'in:stabil,menengah,mendesak'],
            'judul' => ['required', 'string', 'max:255'],
            'tujuan' => ['nullable', 'string'],
            'kontak' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ];
    }
}
