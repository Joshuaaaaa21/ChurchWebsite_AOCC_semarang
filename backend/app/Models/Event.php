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
}
