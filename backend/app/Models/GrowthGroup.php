<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public function photoUrl(): string
    {
        return (string) $this->resolveMediaUrl($this->photo_path, 'assets/images/growth/youth.png');
    }

    /**
     * @return list<string>
     */
    public function galleryImageUrls(): array
    {
        $items = is_array($this->gallery_images) ? $this->gallery_images : [];
        $resolved = [];

        foreach ($items as $item) {
            $url = $this->resolveMediaUrl(is_string($item) ? $item : null);

            if ($url !== null) {
                $resolved[] = $url;
            }
        }

        if ($resolved === []) {
            $resolved[] = $this->photoUrl();
        }

        return $resolved;
    }
}
