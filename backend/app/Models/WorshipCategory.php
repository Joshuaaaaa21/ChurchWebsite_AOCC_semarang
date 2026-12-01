<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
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
        'display_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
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

    public function heroImageUrl(): ?string
    {
        return $this->resolveMediaUrl($this->hero_image_path);
    }
}
