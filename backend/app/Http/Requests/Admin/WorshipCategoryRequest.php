<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorshipCategoryRequest extends FormRequest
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
        $categoryId = $this->route('worship_category')?->id;

        return [
            'slug' => [
                'nullable',
                'string',
                'max:50',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('worship_categories', 'slug')->ignore($categoryId),
            ],
            'name' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:4000'],
            'schedule_label' => ['nullable', 'string', 'max:120'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_hero_image' => ['nullable', 'boolean'],
            'selected_hero_image' => ['nullable', 'string', 'max:255'],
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
            'sessions' => ['nullable', 'array'],
            'sessions.*.id' => ['nullable', 'integer'],
            'sessions.*.title' => ['nullable', 'string', 'max:160'],
            'sessions.*.day' => ['nullable', 'string', 'max:60'],
            'sessions.*.time' => ['nullable', 'string', 'max:60'],
            'sessions.*.room' => ['nullable', 'string', 'max:200'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hero_image.image' => 'Banner ibadah harus berupa file gambar.',
            'hero_image.mimes' => 'Format banner ibadah harus JPG, PNG, atau WebP.',
            'hero_image.max' => 'Ukuran banner ibadah maksimal 5 MB.',
            'gallery_files.*.image' => 'Semua foto galeri harus berupa file gambar.',
            'gallery_files.*.mimes' => 'Format foto galeri harus JPG, PNG, atau WebP.',
            'gallery_files.*.max' => 'Ukuran setiap foto galeri maksimal 5 MB.',
        ];
    }
}
