<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PastorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'role_title' => ['required', 'string', 'max:150'],
            'bio' => ['nullable', 'string', 'max:4000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'gallery_files' => ['nullable', 'array', 'max:12'],
            'gallery_files.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'gallery_order' => ['nullable', 'array'],
            'gallery_order.*' => ['string', 'max:255'],
            'gallery_remove' => ['nullable', 'array'],
            'gallery_remove.*' => ['string', 'max:255'],
            'selected_photo' => ['nullable', 'string', 'max:255'],
            'use_photo' => ['nullable', 'boolean'],
            'photo_alt' => ['nullable', 'string', 'max:200'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photo.image' => 'File foto gembala harus berupa gambar.',
            'photo.mimes' => 'Format foto gembala harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto gembala maksimal 1 MB.',
            'gallery_files.*.image' => 'Semua file galeri foto harus berupa gambar.',
            'gallery_files.*.mimes' => 'Format foto galeri harus JPG, PNG, atau WebP.',
            'gallery_files.*.max' => 'Ukuran setiap foto galeri maksimal 1 MB.',
        ];
    }
}
