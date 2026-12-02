<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pastor extends Model
{
    use HasFactory;
    use ResolvesMediaUrl;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'role_title',
        'bio',
        'photo_path',
        'photo_alt',
        'gallery_photos',
        'use_photo',
        'display_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gallery_photos' => 'array',
            'use_photo' => 'boolean',
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<Pastor>  $query
     * @return Builder<Pastor>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('display_order')->orderBy('id');
    }

    public function photoUrl(): string
    {
        if ($this->use_photo === false) {
            return '/assets/images/pastors/pastor-placeholder.svg';
        }

        return (string) $this->resolveMediaUrl($this->photo_path, 'assets/images/pastors/pastor-placeholder.svg');
    }

    /**
     * All stored photo candidates (active photo + saved gallery photos) for the admin photo selector.
     *
     * @return list<array{path: string, url: string}>
     */
    public function galleryPhotoItems(): array
    {
        $paths = [];

        if (is_string($this->photo_path) && trim($this->photo_path) !== '') {
            $paths[] = trim($this->photo_path);
        }

        if (is_array($this->gallery_photos)) {
            foreach ($this->gallery_photos as $item) {
                if (is_string($item) && trim($item) !== '') {
                    $paths[] = trim($item);
                }
            }
        }

        $result = [];

        foreach (array_values(array_unique($paths)) as $path) {
            $url = $this->resolveMediaUrl($path);

            if ($url !== null) {
                $result[] = ['path' => $path, 'url' => $url];
            }
        }

        return $result;
    }
}
