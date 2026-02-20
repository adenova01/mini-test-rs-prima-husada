<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TindakanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_tindakan' => 'required|string|max:255',
            'tarif' => 'required|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_tindakan.required' => 'Nama tindakan wajib diisi.',
            'tarif.required' => 'Tarif wajib diisi.',
            'tarif.numeric' => 'Tarif harus berupa angka.',
            'tarif.min' => 'Tarif tidak boleh negatif.',
        ];
    }
}
