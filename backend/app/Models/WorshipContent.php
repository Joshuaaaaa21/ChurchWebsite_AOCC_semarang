<?php

namespace App\Models;

use App\Enums\WorshipSectionType;
use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorshipContent extends Model
{
    use HasFactory;
    use ResolvesMediaUrl;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'worship_category_id',
        'section_type',
        'title',
        'subtitle',
        'body',
        'media_url',
        'image_path',
        'display_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'section_type' => WorshipSectionType::class,
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<WorshipContent>  $query
     * @return Builder<WorshipContent>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('display_order')->orderBy('id');
    }

    /**
     * @return BelongsTo<WorshipCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(WorshipCategory::class, 'worship_category_id');
    }

    public function imageUrl(): ?string
    {
        return $this->resolveMediaUrl($this->image_path);
    }
}
