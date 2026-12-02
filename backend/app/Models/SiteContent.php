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
            $lines = [];

            foreach ($decoded as $item) {
                if (is_array($item) && isset($item['label'], $item['text'])) {
                    $lines[] = trim((string) $item['label']).': '.trim((string) $item['text']);
                } elseif (is_string($item) && trim($item) !== '') {
                    $lines[] = trim($item);
                }
            }

            return $lines;
        }

        $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $lines), static fn (string $line): bool => $line !== ''));
    }

    /**
     * Parse list-type content into structured label/text rows for both public rendering and human-friendly editing.
     *
     * @return list<array{label: string, text: string}>
     */
    public function toKeyTextRows(): array
    {
        $raw = trim((string) $this->content_value);

        if ($raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        if (is_array($decoded)) {
            $rows = [];

            foreach ($decoded as $entry) {
                if (is_array($entry) && (isset($entry['label']) || isset($entry['text']))) {
                    $label = trim((string) ($entry['label'] ?? ''));
                    $text = trim((string) ($entry['text'] ?? ''));

                    if ($label !== '' || $text !== '') {
                        $rows[] = ['label' => $label, 'text' => $text];
                    }
                }
            }

            if ($rows !== []) {
                return $rows;
            }
        }

        $rows = [];

        foreach ($this->toLines() as $line) {
            $parts = explode('|', $line, 2);
            $rows[] = [
                'label' => trim($parts[0]),
                'text' => trim($parts[1] ?? $parts[0]),
            ];
        }

        return $rows;
    }

    public function humanReadablePreview(): string
    {
        if ($this->content_type === SiteContentType::List) {
            $rows = $this->toKeyTextRows();

            if ($rows === []) {
                return 'Belum ada poin';
            }

            $labels = array_values(array_filter(array_map(
                static fn (array $row): string => $row['label'] !== '' ? $row['label'] : $row['text'],
                $rows
            )));

            return count($rows).' poin — '.implode(', ', array_slice($labels, 0, 4))
                .(count($labels) > 4 ? ', ...' : '');
        }

        if ($this->content_type === SiteContentType::Image) {
            return trim((string) $this->content_value) !== '' ? 'Gambar aktif terpasang' : 'Belum ada gambar';
        }

        return (string) ($this->content_value ?? '');
    }
}
