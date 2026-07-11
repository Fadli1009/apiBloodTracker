<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreResponDonorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'permintaan_id' => ['required', 'integer', 'exists:permintaan_darurat,id'],
            'pendonor_id' => ['required', 'integer', 'exists:users,id'],
            'status' => ['sometimes', 'string', 'in:bersedia,batal,selesai'],
        ];
    }
}
