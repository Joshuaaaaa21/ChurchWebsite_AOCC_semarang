<?php

namespace App\Http\Requests\Admin;

use App\Services\YouTubeUrlService;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class SermonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(YouTubeUrlService $youtubeUrls): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'speaker_name' => ['required', 'string', 'max:120'],
            'sermon_date' => ['required', 'date'],
            'sermon_time' => ['nullable', 'string', 'max:40'],
            'youtube_url' => [
                'required',
                'url',
                'max:255',
                function (string $attribute, mixed $value, Closure $fail) use ($youtubeUrls): void {
                    if (! $youtubeUrls->isValidYouTubeUrl((string) $value)) {
                        $fail('Tautan YouTube harus berasal dari domain youtube.com atau youtu.be.');
                    }
                },
            ],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_thumbnail' => ['nullable', 'boolean'],
            'summary' => ['nullable', 'string', 'max:100000'],
            'display_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'thumbnail.image' => 'Thumbnail harus berupa file gambar.',
            'thumbnail.mimes' => 'Format thumbnail harus JPG, PNG, atau WebP.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 5 MB.',
        ];
    }
}
