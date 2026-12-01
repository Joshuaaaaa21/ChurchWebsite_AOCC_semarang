<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrowthGroup extends Model
{
    use HasFactory;
    use ResolvesMediaUrl;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'name',
        'tagline',
        'schedule_label',
        'description',
        'photo_path',
        'gallery_images',
        'contact_person_id',
        'whatsapp_number',
        'display_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<GrowthGroup>  $query
     * @return Builder<GrowthGroup>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('display_order')->orderBy('id');
    }

    /**
     * @return BelongsTo<ContactPerson, $this>
     */
    public function contactPerson(): BelongsTo
    {
        return $this->belongsTo(ContactPerson::class, 'contact_person_id');
    }

    public function photoUrl(): string
    {
        return (string) $this->resolveMediaUrl($this->photo_path, 'assets/images/growth/youth.png');
    }

    /**
     * @return list<string>
     */
    public function galleryImageUrls(): array
    {
        $resolved = $this->resolveGalleryUrls($this->gallery_images, $this->photo_path);

        if ($resolved === []) {
            $resolved[] = $this->photoUrl();
        }

        return $resolved;
    }

    /**
     * @return list<array{path: string, url: string}>
     */
    public function galleryItems(): array
    {
        $paths = [];

        if (is_string($this->photo_path) && trim($this->photo_path) !== '') {
            $paths[] = trim($this->photo_path);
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

    public function resolvedWhatsappUrl(): ?string
    {
        if (is_string($this->whatsapp_number) && trim($this->whatsapp_number) !== '') {
            return $this->buildWhatsappUrl($this->whatsapp_number);
        }

        return $this->contactPerson?->resolvedWhatsappUrl();
    }

    public function resolvedWhatsappNumber(): ?string
    {
        if (is_string($this->whatsapp_number) && trim($this->whatsapp_number) !== '') {
            return trim($this->whatsapp_number);
        }

        return $this->contactPerson?->whatsapp_number;
    }
}
