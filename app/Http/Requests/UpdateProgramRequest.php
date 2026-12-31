<?php

namespace App\Http\Requests;

use App\Enums\ProgramCategory;
use App\Models\Program;
use App\Support\Permissions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermission(Permissions::PROGRAM_UPDATE);
    }

    public function rules(): array
    {
        /** @var Program $program */
        $program = $this->route('program');

        return [
            'judul' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('programs', 'slug')->ignore($program?->id)],
            'kategori' => ['required', Rule::enum(ProgramCategory::class)],
            'ringkasan' => ['nullable', 'string', 'max:1000'],
            'konten' => ['nullable', 'string', 'max:10000'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'link_url' => ['nullable', 'string', 'max:500'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'hapus_gambar' => ['nullable', 'boolean'],
        ];
    }
}
