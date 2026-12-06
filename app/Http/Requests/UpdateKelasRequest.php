<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $idwalas = $this->route('id');

        return [
            'jenjang' => 'required|string|max:20',
            'namakelas' => 'required|string|max:50',
            'tahunajaran' => 'required|string|max:20',
            'idguru' => [
                'required',
                'integer',
                'exists:dataguru,idguru',
                Rule::unique('datawalas', 'idguru')->ignore($idwalas, 'idwalas'),
            ],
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
        ];
    }
}
