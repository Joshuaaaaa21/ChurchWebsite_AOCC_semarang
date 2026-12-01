<?php

namespace App\Http\Requests\Admin;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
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
        $eventId = $this->route('event')?->id;

        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => [
                'nullable',
                'string',
                'max:180',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('events', 'slug')->ignore($eventId),
            ],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'selected_thumbnail' => ['nullable', 'string', 'max:255'],
            'thumbnail_alt' => ['nullable', 'string', 'max:200'],
            'gallery_files' => ['nullable', 'array', 'max:15'],
            'gallery_files.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'gallery_order' => ['nullable', 'array'],
            'gallery_order.*' => ['string', 'max:255'],
            'gallery_remove' => ['nullable', 'array'],
            'gallery_remove.*' => ['string', 'max:255'],
            'short_description' => ['required', 'string', 'max:300'],
            'description' => ['required', 'string', 'max:6000'],
            'venue_name' => ['required', 'string', 'max:160'],
            'address' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'external_url' => [
                'nullable',
                'string',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail): void {
                    $trimmed = trim((string) $value);

                    if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                        return;
                    }

                    if (filter_var($trimmed, FILTER_VALIDATE_URL) === false) {
                        $fail('Tautan eksternal harus berupa URL https:// yang valid atau anchor #pendaftaran.');

                        return;
                    }

                    $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));

                    if (! in_array($scheme, ['http', 'https'], true)) {
                        $fail('Tautan eksternal hanya boleh menggunakan skema http atau https.');
                    }
                },
            ],
            'external_link_label' => ['nullable', 'string', 'max:100'],
            'contact_person_id' => ['nullable', 'integer', 'exists:contact_persons,id'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'thumbnail.image' => 'Thumbnail acara harus berupa file gambar.',
            'thumbnail.mimes' => 'Format thumbnail acara harus JPG, PNG, atau WebP.',
            'thumbnail.max' => 'Ukuran thumbnail acara maksimal 1 MB.',
            'gallery_files.*.image' => 'Semua foto galeri acara harus berupa file gambar.',
            'gallery_files.*.mimes' => 'Format foto galeri acara harus JPG, PNG, atau WebP.',
            'gallery_files.*.max' => 'Ukuran setiap foto galeri acara maksimal 1 MB.',
        ];
    }
}
