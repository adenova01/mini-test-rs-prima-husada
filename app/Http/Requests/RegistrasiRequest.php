<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pasien_id' => 'required|exists:pasiens,id',
            'dokter_id' => 'required|exists:dokters,id',
            'tanggal_registrasi' => 'required|date',
            'keluhan' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'pasien_id.required' => 'Pasien wajib dipilih.',
            'pasien_id.exists' => 'Pasien tidak ditemukan.',
            'dokter_id.required' => 'Dokter wajib dipilih.',
            'dokter_id.exists' => 'Dokter tidak ditemukan.',
            'tanggal_registrasi.required' => 'Tanggal registrasi wajib diisi.',
            'keluhan.required' => 'Keluhan wajib diisi.',
        ];
    }
}
