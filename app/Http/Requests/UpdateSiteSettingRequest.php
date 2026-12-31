<?php

namespace App\Http\Requests;

use App\Support\Permissions;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasPermission(Permissions::MENU_TAMPILAN);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'settings' => ['required', 'array'],

            // Hero / SEO karier (existing)
            'settings.hero_eyebrow' => ['required', 'string', 'max:255'],
            'settings.hero_title' => ['required', 'string', 'max:255'],
            'settings.hero_lede' => ['required', 'string', 'max:1000'],
            'settings.seo_title' => ['nullable', 'string', 'max:255'],
            'settings.seo_description' => ['nullable', 'string', 'max:500'],

            // Kontak
            'settings.kontak_telepon' => ['required', 'string', 'max:50'],
            'settings.kontak_wa_nomor' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'settings.kontak_wa_label' => ['required', 'string', 'max:50'],
            'settings.kontak_email' => ['required', 'email', 'max:255'],
            'settings.kontak_alamat' => ['required', 'string', 'max:500'],

            // Landing hero & video
            'settings.landing_hero_title' => ['nullable', 'string', 'max:255'],
            'settings.landing_hero_subtitle' => ['nullable', 'string', 'max:500'],
            'settings.landing_hero_image' => ['nullable', 'string', 'max:500'],
            'settings.landing_video_title' => ['nullable', 'string', 'max:255'],
            'settings.landing_video_description' => ['nullable', 'string', 'max:1000'],
            'settings.landing_video_thumbnail' => ['nullable', 'string', 'max:500'],
            'settings.landing_video_url' => ['nullable', 'string', 'max:500'],

            // Landing CTA
            'settings.landing_activity_title' => ['nullable', 'string', 'max:255'],
            'settings.landing_activity_description' => ['nullable', 'string', 'max:1000'],
            'settings.landing_event_title' => ['nullable', 'string', 'max:255'],
            'settings.landing_event_description' => ['nullable', 'string', 'max:1000'],

            // Banner halaman
            'settings.lowongan_banner_title' => ['nullable', 'string', 'max:255'],
            'settings.lowongan_banner_description' => ['nullable', 'string', 'max:1000'],
            'settings.program_banner_title' => ['nullable', 'string', 'max:255'],
            'settings.program_banner_description' => ['nullable', 'string', 'max:1000'],
            'settings.bantuan_banner_title' => ['nullable', 'string', 'max:255'],
            'settings.bantuan_banner_description' => ['nullable', 'string', 'max:1000'],

            // SEO per halaman
            'settings.lowongan_seo_title' => ['nullable', 'string', 'max:255'],
            'settings.lowongan_seo_description' => ['nullable', 'string', 'max:500'],
            'settings.program_seo_title' => ['nullable', 'string', 'max:255'],
            'settings.program_seo_description' => ['nullable', 'string', 'max:500'],
            'settings.bantuan_seo_title' => ['nullable', 'string', 'max:255'],
            'settings.bantuan_seo_description' => ['nullable', 'string', 'max:500'],

            // Footer / sosmed
            'settings.sosmed_instagram' => ['nullable', 'string', 'max:255'],
            'settings.sosmed_facebook' => ['nullable', 'string', 'max:255'],
            'settings.sosmed_youtube' => ['nullable', 'string', 'max:255'],
            'settings.sosmed_x' => ['nullable', 'string', 'max:255'],
            'settings.sosmed_linkedin' => ['nullable', 'string', 'max:255'],
            'settings.footer_syarat_url' => ['nullable', 'string', 'max:255'],
            'settings.footer_privasi_url' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'settings.hero_eyebrow.required' => 'Teks kecil hero wajib diisi.',
            'settings.hero_title.required' => 'Judul hero wajib diisi.',
            'settings.hero_lede.required' => 'Paragraf hero wajib diisi.',
            'settings.seo_title.max' => 'Judul SEO maksimal 255 karakter.',
            'settings.seo_description.max' => 'Deskripsi SEO maksimal 500 karakter.',
            'settings.kontak_telepon.required' => 'Nomor telepon wajib diisi.',
            'settings.kontak_wa_nomor.required' => 'Nomor WhatsApp wajib diisi.',
            'settings.kontak_wa_nomor.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
            'settings.kontak_wa_label.required' => 'Teks WhatsApp wajib diisi.',
            'settings.kontak_email.required' => 'Email wajib diisi.',
            'settings.kontak_email.email' => 'Format email tidak valid.',
            'settings.kontak_alamat.required' => 'Alamat wajib diisi.',
        ];
    }
}
