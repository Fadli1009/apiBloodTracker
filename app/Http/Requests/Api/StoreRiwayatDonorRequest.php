<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreRiwayatDonorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pendonor_id' => ['required', 'integer', 'exists:users,id'],
            'lokasi_id' => ['required', 'integer', 'exists:lokasi_donor,id'],
            'tanggal_donor' => ['required', 'date'],
            'volume_ml' => ['sometimes', 'integer', 'min:1'],
            'nomor_sertifikat' => ['nullable', 'string', 'max:50', 'unique:riwayat_donor,nomor_sertifikat'],
            'dicatat_oleh' => ['nullable', 'integer', 'exists:users,id'],
            'status_validasi' => ['sometimes', 'string', 'in:menunggu,valid,tidak_valid,dihapus'],
        ];
    }
}
