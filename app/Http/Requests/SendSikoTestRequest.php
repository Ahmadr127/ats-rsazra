<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SendSikoTestRequest extends FormRequest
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
            'link_1' => ['required', 'string', 'max:2048', 'url:http,https'],
            'link_2' => ['required', 'string', 'max:2048', 'url:http,https'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'panduan' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'link_1.required' => 'Link 1 wajib diisi.',
            'link_1.url' => 'Link 1 harus berupa URL yang valid (http atau https).',
            'link_2.required' => 'Link 2 wajib diisi.',
            'link_2.url' => 'Link 2 harus berupa URL yang valid (http atau https).',
            'catatan.max' => 'Catatan maksimal 2000 karakter.',
            'panduan.image' => 'Panduan harus berupa gambar.',
            'panduan.mimes' => 'Panduan harus berformat JPG, JPEG, PNG, atau WEBP.',
            'panduan.max' => 'Ukuran panduan maksimal 5 MB.',
        ];
    }
}
