<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sermon extends Model
{
    use HasFactory;
    use ResolvesMediaUrl;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'speaker_name',
        'sermon_date',
        'sermon_time',
        'youtube_url',
        'youtube_video_id',
        'thumbnail_path',
        'summary',
        'views_count',
        'likes_count',
        'display_order',
        'is_published',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sermon_date' => 'date',
            'views_count' => 'integer',
            'likes_count' => 'integer',
            'display_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @param  Builder<Sermon>  $query
     * @return Builder<Sermon>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->orderBy('display_order')
            ->orderByDesc('sermon_date')
            ->orderByDesc('id');
    }

    public function hasCustomUploadedThumbnail(): bool
    {
        return is_string($this->thumbnail_path) && str_starts_with(trim($this->thumbnail_path), 'uploads/');
    }

    public function youtubeThumbnailUrl(): ?string
    {
        if (empty($this->youtube_video_id)) {
            return null;
        }

        return 'https://i.ytimg.com/vi/'.$this->youtube_video_id.'/hqdefault.jpg';
    }

    public function thumbnailUrl(): string
    {
        if ($this->hasCustomUploadedThumbnail()) {
            return (string) $this->resolveMediaUrl($this->thumbnail_path, 'assets/images/sermons/sermon-1-placeholder.svg');
        }

        $youtubeThumbnail = $this->youtubeThumbnailUrl();

        if ($youtubeThumbnail !== null) {
            return $youtubeThumbnail;
        }

        if (! empty($this->thumbnail_path)) {
            return (string) $this->resolveMediaUrl($this->thumbnail_path, 'assets/images/sermons/sermon-1-placeholder.svg');
        }

        return asset('assets/images/sermons/sermon-1-placeholder.svg');
    }
}
