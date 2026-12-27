<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'hero_eyebrow' => ['nullable', 'string', 'max:150'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['required', 'string', 'max:2000'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hero_image_alt' => ['nullable', 'string', 'max:255'],
            'remove_hero_image' => ['sometimes', 'boolean'],

            'welcome_eyebrow' => ['nullable', 'string', 'max:150'],
            'welcome_title' => ['required', 'string', 'max:255'],
            'welcome_quote' => ['required', 'string', 'max:1000'],
            'welcome_paragraph' => ['required', 'string', 'max:2000'],
            'welcome_name' => ['required', 'string', 'max:255'],
            'welcome_role' => ['required', 'string', 'max:255'],
            'welcome_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'welcome_image_alt' => ['nullable', 'string', 'max:255'],
            'remove_welcome_image' => ['sometimes', 'boolean'],

            'about' => ['required', 'string'],
            'vision' => ['required', 'string', 'max:2000'],
            'missions' => ['required', 'string'],

            'footer_description' => ['required', 'string', 'max:1000'],
            'footer_address' => ['required', 'string', 'max:500'],
            'footer_phone' => ['required', 'string', 'max:50'],
            'footer_email' => ['required', 'string', 'email', 'max:255'],
            'footer_legal_email' => ['required', 'string', 'email', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hero_title.required' => 'Judul hero wajib diisi.',
            'hero_description.required' => 'Deskripsi hero wajib diisi.',
            'welcome_title.required' => 'Judul sambutan wajib diisi.',
            'welcome_quote.required' => 'Kutipan sambutan wajib diisi.',
            'welcome_paragraph.required' => 'Paragraf sambutan wajib diisi.',
            'welcome_name.required' => 'Nama pimpinan wajib diisi.',
            'welcome_role.required' => 'Jabatan pimpinan wajib diisi.',
            'about.required' => 'Tentang institusi wajib diisi.',
            'vision.required' => 'Visi wajib diisi.',
            'missions.required' => 'Misi wajib diisi.',
            'footer_description.required' => 'Deskripsi footer wajib diisi.',
            'footer_address.required' => 'Alamat wajib diisi.',
            'footer_phone.required' => 'Telepon wajib diisi.',
            'footer_email.required' => 'Surel wajib diisi.',
            'footer_email.email' => 'Format surel tidak valid.',
            'footer_legal_email.required' => 'Surel bantuan hukum wajib diisi.',
            'footer_legal_email.email' => 'Format surel bantuan hukum tidak valid.',
            'hero_image.image' => 'Berkas gambar hero tidak valid.',
            'hero_image.mimes' => 'Gambar hero harus berformat JPG, PNG, atau WEBP.',
            'hero_image.max' => 'Ukuran gambar hero maksimal 2 MB.',
            'welcome_image.image' => 'Berkas gambar sambutan tidak valid.',
            'welcome_image.mimes' => 'Gambar sambutan harus berformat JPG, PNG, atau WEBP.',
            'welcome_image.max' => 'Ukuran gambar sambutan maksimal 2 MB.',
        ];
    }
}
