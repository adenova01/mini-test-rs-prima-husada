<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DokterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_dokter' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'tarif_konsultasi' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_dokter.required' => 'Nama dokter wajib diisi.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'tarif_konsultasi.required' => 'Tarif konsultasi wajib diisi.',
            'tarif_konsultasi.numeric' => 'Tarif konsultasi harus berupa angka.',
            'tarif_konsultasi.min' => 'Tarif konsultasi tidak boleh negatif.',
        ];
    }
}
