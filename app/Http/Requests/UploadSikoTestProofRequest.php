<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UploadSikoTestProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'proofs_1' => ['required', 'array', 'min:1', 'max:5'],
            'proofs_1.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'proofs_2' => ['required', 'array', 'min:1', 'max:5'],
            'proofs_2.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'proofs_1.required' => 'Minimal satu gambar bukti untuk Link 1 wajib diunggah.',
            'proofs_1.array' => 'Bukti Link 1 harus berupa gambar.',
            'proofs_1.min' => 'Minimal satu gambar bukti untuk Link 1 wajib diunggah.',
            'proofs_1.max' => 'Maksimal 5 gambar bukti untuk Link 1 dalam satu pengiriman.',
            'proofs_1.*.image' => 'Setiap bukti Link 1 harus berupa gambar.',
            'proofs_1.*.mimes' => 'Format gambar Link 1 harus JPG, JPEG, PNG, atau WEBP.',
            'proofs_1.*.max' => 'Ukuran setiap gambar Link 1 maksimal 5 MB.',
            'proofs_2.required' => 'Minimal satu gambar bukti untuk Link 2 wajib diunggah.',
            'proofs_2.array' => 'Bukti Link 2 harus berupa gambar.',
            'proofs_2.min' => 'Minimal satu gambar bukti untuk Link 2 wajib diunggah.',
            'proofs_2.max' => 'Maksimal 5 gambar bukti untuk Link 2 dalam satu pengiriman.',
            'proofs_2.*.image' => 'Setiap bukti Link 2 harus berupa gambar.',
            'proofs_2.*.mimes' => 'Format gambar Link 2 harus JPG, JPEG, PNG, atau WEBP.',
            'proofs_2.*.max' => 'Ukuran setiap gambar Link 2 maksimal 5 MB.',
        ];
    }
}
