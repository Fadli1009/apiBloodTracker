<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreGolonganDarahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode' => ['required', 'string', 'max:3', 'unique:golongan_darah,kode'],
            'nama' => ['required', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string'],
        ];
    }
}
