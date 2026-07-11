<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStokDarahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'golongan_darah_kode' => ['required', 'string', 'max:3', 'exists:golongan_darah,kode'],
            'lokasi_id' => ['required', 'integer', 'exists:lokasi_donor,id'],
            'jumlah' => ['required', 'integer', 'min:0'],
        ];
    }
}
