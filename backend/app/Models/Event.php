<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    use HasFactory;
    use ResolvesMediaUrl;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'thumbnail_path',
        'thumbnail_alt',
        'gallery_images',
        'short_description',
        'description',
        'venue_name',
        'address',
        'starts_at',
        'ends_at',
        'external_url',
        'external_link_label',
        'contact_person_id',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @param  Builder<Event>  $query
     * @return Builder<Event>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('starts_at')->orderBy('id');
    }

    /**
     * @return BelongsTo<ContactPerson, $this>
     */
    public function contactPerson(): BelongsTo
    {
        return $this->belongsTo(ContactPerson::class, 'contact_person_id');
    }

    public function thumbnailUrl(): string
    {
        return (string) $this->resolveMediaUrl($this->thumbnail_path, 'assets/images/events/event-1-placeholder.svg');
    }

    /**
     * Synchronized pop-up gallery: starts with the active card thumbnail followed by any extra gallery photos.
     *
     * @return list<string>
     */
    public function galleryImageUrls(): array
    {
        $resolved = $this->resolveGalleryUrls($this->gallery_images, $this->thumbnail_path);

        if ($resolved === []) {
            $resolved[] = $this->thumbnailUrl();
        }

        return $resolved;
    }

    /**
     * @return list<array{path: string, url: string}>
     */
    public function galleryItems(): array
    {
        $paths = [];

        if (is_string($this->thumbnail_path) && trim($this->thumbnail_path) !== '') {
            $paths[] = trim($this->thumbnail_path);
        }

        if (is_array($this->gallery_images)) {
            foreach ($this->gallery_images as $item) {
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
