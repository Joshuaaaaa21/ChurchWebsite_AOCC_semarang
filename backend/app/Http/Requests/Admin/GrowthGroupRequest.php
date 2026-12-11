<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GrowthGroupRequest extends FormRequest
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
        $groupId = $this->route('growth_group')?->id;

        return [
            'slug' => [
                'nullable',
                'string',
                'max:50',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('growth_groups', 'slug')->ignore($groupId),
            ],
            'name' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'schedule_label' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:4000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_photo' => ['nullable', 'boolean'],
            'selected_photo' => ['nullable', 'string', 'max:255'],
            'gallery_files' => ['nullable', 'array', 'max:15'],
            'gallery_files.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'gallery_order' => ['nullable', 'array'],
            'gallery_order.*' => ['string', 'max:255'],
            'gallery_remove' => ['nullable', 'array'],
            'gallery_remove.*' => ['string', 'max:255'],
            'contact_person_id' => ['nullable', 'integer', 'exists:contact_persons,id'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'display_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photo.image' => 'Foto utama komsel harus berupa file gambar.',
            'photo.mimes' => 'Format foto komsel harus JPG, PNG, atau WebP.',
            'photo.max' => 'Ukuran foto komsel maksimal 5 MB.',
            'gallery_files.*.image' => 'Semua foto galeri harus berupa file gambar.',
            'gallery_files.*.mimes' => 'Format foto galeri harus JPG, PNG, atau WebP.',
            'gallery_files.*.max' => 'Ukuran setiap foto galeri maksimal 5 MB.',
        ];
    }
}
