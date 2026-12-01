<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorshipCategory extends Model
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
        'description',
        'schedule_label',
        'hero_image_path',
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
     * @param  Builder<WorshipCategory>  $query
     * @return Builder<WorshipCategory>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('display_order')->orderBy('id');
    }

    /**
     * @return HasMany<WorshipContent, $this>
     */
    public function contents(): HasMany
    {
        return $this->hasMany(WorshipContent::class)->orderBy('display_order')->orderBy('id');
    }

    /**
     * @return HasMany<WorshipContent, $this>
     */
    public function activeContents(): HasMany
    {
        return $this->hasMany(WorshipContent::class)
            ->where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('id');
    }

    /**
     * @return BelongsTo<ContactPerson, $this>
     */
    public function contactPerson(): BelongsTo
    {
        return $this->belongsTo(ContactPerson::class, 'contact_person_id');
    }

    public function heroImageUrl(): ?string
    {
        return $this->resolveMediaUrl($this->hero_image_path);
    }

    /**
     * @return list<string>
     */
    public function galleryImageUrls(): array
    {
        return $this->resolveGalleryUrls($this->gallery_images, $this->hero_image_path);
    }

    /**
     * @return list<array{path: string, url: string}>
     */
    public function galleryItems(): array
    {
        $items = is_array($this->gallery_images) ? $this->gallery_images : [];
        $result = [];

        foreach ($items as $item) {
            if (is_string($item) && trim($item) !== '') {
                $path = trim($item);
                $url = $this->resolveMediaUrl($path);

                if ($url !== null) {
                    $result[] = ['path' => $path, 'url' => $url];
                }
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
