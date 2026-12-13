<?php

namespace Tests\Unit;

use App\Services\RichTextFormatter;
use Tests\TestCase;

class RichTextFormatterTest extends TestCase
{
    public function test_it_converts_notion_markdown_shortcuts_and_preserves_line_breaks(): void
    {
        $formatter = new RichTextFormatter;

        $input = <<<'MD'
# Judul Utama
## Sub Judul Dua
### Poin Ketiga

Paragraf dengan **teks tebal**, *miring*, __garis bawah__, ~~coret~~, dan ==sorot ayat==.
Baris kedua tetap turun setelah Enter.

| Kasih itu sabar, kasih itu murah hati.

- Poin pertama
- Poin kedua

1. Langkah satu
2. Langkah dua

---
MD;

        $html = $formatter->toSafeHtml($input);

        $this->assertStringContainsString('<h1>Judul Utama</h1>', $html);
        $this->assertStringContainsString('<h2>Sub Judul Dua</h2>', $html);
        $this->assertStringContainsString('<h3>Poin Ketiga</h3>', $html);
        $this->assertStringContainsString('<strong>teks tebal</strong>', $html);
        $this->assertStringContainsString('<em>miring</em>', $html);
        $this->assertStringContainsString('<u>garis bawah</u>', $html);
        $this->assertStringContainsString('<s>coret</s>', $html);
        $this->assertStringContainsString('<mark>sorot ayat</mark>', $html);
        $this->assertStringContainsString('<br>Baris kedua tetap turun setelah Enter.', $html);
        $this->assertStringContainsString('<blockquote><p>Kasih itu sabar, kasih itu murah hati.</p></blockquote>', $html);
        $this->assertStringContainsString('<ul><li>Poin pertama</li><li>Poin kedua</li></ul>', $html);
        $this->assertStringContainsString('<ol><li>Langkah satu</li><li>Langkah dua</li></ol>', $html);
        $this->assertStringContainsString('<hr>', $html);
        $this->assertStringNotContainsString('##', $html);
        $this->assertStringNotContainsString('**', $html);
    }

    public function test_it_sanitizes_xss_and_upgrades_residual_markdown_inside_html(): void
    {
        $formatter = new RichTextFormatter;

        $dirty = '<p onclick="alert(1)">## Subjudul Baru</p><p>**Tebal** dan <script>alert("xss")</script><u>Garis Bawah</u></p><p>| Kutipan Firman</p>';
        $safe = $formatter->toSafeHtml($dirty);

        $this->assertStringContainsString('<h2>Subjudul Baru</h2>', $safe);
        $this->assertStringContainsString('<strong>Tebal</strong>', $safe);
        $this->assertStringContainsString('<u>Garis Bawah</u>', $safe);
        $this->assertStringContainsString('<blockquote><p>Kutipan Firman</p></blockquote>', $safe);
        $this->assertStringNotContainsString('<script', $safe);
        $this->assertStringNotContainsString('onclick', $safe);
        $this->assertStringNotContainsString('alert', $safe);
    }
}
