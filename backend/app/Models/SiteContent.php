<?php

namespace App\Models;

use App\Enums\SiteContentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'section',
        'content_key',
        'content_type',
        'label',
        'content_value',
        'display_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content_type' => SiteContentType::class,
            'display_order' => 'integer',
        ];
    }

    /**
     * Parse list-type content (newline-separated or JSON array) into a clean list of lines.
     *
     * @return list<string>
     */
    public function toLines(): array
    {
        $raw = trim((string) $this->content_value);

        if ($raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        if (is_array($decoded)) {
            return array_values(array_filter(array_map(
                static fn (mixed $item): string => trim((string) $item),
                $decoded
            ), static fn (string $line): bool => $line !== ''));
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $lines), static fn (string $line): bool => $line !== ''));
    }
}
