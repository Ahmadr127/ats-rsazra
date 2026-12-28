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
        ];
    }
}
