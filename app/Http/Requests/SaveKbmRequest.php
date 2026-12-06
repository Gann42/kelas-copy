<?php

namespace App\Http\Requests;

use App\Models\kbm;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SaveKbmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'idguru' => 'required|integer|exists:dataguru,idguru',
            'idwalas' => 'required|integer|exists:datawalas,idwalas',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'mulai' => 'required|date_format:H:i',
            'selesai' => 'required|date_format:H:i|after:mulai',
        ];
    }

    public function messages(): array
    {
        return [
            'idguru.required' => 'Guru wajib dipilih.',
            'idwalas.required' => 'Kelas wajib dipilih.',
            'hari.required' => 'Hari wajib dipilih.',
            'hari.in' => 'Hari harus antara Senin sampai Sabtu.',
            'mulai.required' => 'Jam mulai wajib diisi.',
            'mulai.date_format' => 'Format jam mulai harus HH:MM.',
            'selesai.required' => 'Jam selesai wajib diisi.',
            'selesai.date_format' => 'Format jam selesai harus HH:MM.',
            'selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $ignoreId = $this->route('id');
            $hari = $this->input('hari');
            $mulai = $this->input('mulai');
            $selesai = $this->input('selesai');

            $baseOverlap = fn () => kbm::where('hari', $hari)
                ->when($ignoreId, fn ($q) => $q->where('idkbm', '!=', $ignoreId))
                ->where('mulai', '<', $selesai)
                ->where('selesai', '>', $mulai);

            if ($baseOverlap()->where('idguru', $this->input('idguru'))->exists()) {
                $validator->errors()->add('mulai', 'Guru yang dipilih sudah memiliki jadwal lain di hari dan jam tersebut.');
            }

            if ($baseOverlap()->where('idwalas', $this->input('idwalas'))->exists()) {
                $validator->errors()->add('idwalas', 'Kelas yang dipilih sudah memiliki jadwal lain di hari dan jam tersebut.');
            }
        });
    }
}
