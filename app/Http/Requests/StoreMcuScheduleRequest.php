<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMcuScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<mixed>|string> */
    public function rules(): array
    {
        return [
            'jadwal' => ['required', 'date', 'after:now'],
            'lokasi' => ['required', 'string', 'max:255'],
            'keterangan_mcu' => ['nullable', 'string', 'max:1000'],
            'surat_pengantar' => ['required', 'file', 'mimes:pdf', 'max:3072'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'surat_pengantar.required' => 'Surat pengantar MCU wajib diunggah.',
            'surat_pengantar.mimes' => 'Surat pengantar MCU harus berupa file PDF.',
            'surat_pengantar.max' => 'Ukuran surat pengantar MCU maksimal 3 MB.',
        ];
    }
}
