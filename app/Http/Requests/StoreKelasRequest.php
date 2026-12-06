<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenjang' => 'required|string|max:20',
            'namakelas' => 'required|string|max:50',
            'tahunajaran' => 'required|string|max:20',
            'idguru' => 'required|integer|exists:dataguru,idguru|unique:datawalas,idguru',
            'siswa_ids' => 'nullable|array',
            'siswa_ids.*' => 'integer|exists:datasiswa,idsiswa|unique:datakelas,idsiswa',
        ];
    }

    public function messages(): array
    {
        return [
            'jenjang.required' => 'Jenjang wajib diisi.',
            'namakelas.required' => 'Nama kelas wajib diisi.',
            'tahunajaran.required' => 'Tahun ajaran wajib diisi.',
            'idguru.required' => 'Wali kelas wajib dipilih.',
            'idguru.unique' => 'Guru yang dipilih sudah menjadi wali kelas lain.',
            'siswa_ids.*.unique' => 'Salah satu siswa yang dipilih sudah terdaftar di kelas lain.',
        ];
    }
}
