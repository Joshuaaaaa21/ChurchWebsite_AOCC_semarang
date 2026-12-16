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

    public function test_it_handles_mixed_underline_and_markdown_syntax_plus_tabs_and_single_tilde(): void
    {
        $formatter = new RichTextFormatter;

        $mixed = <<<'MD'
> **Bagaimana sikap kita dalam memaknai Natal?** ( *Lukas 2 : 8 - 20* )
> Lalu kata malaikat itu: <u>**KESUKAAN BESAR</u>** untuk seluruh bangsa.

	Baris menjorok dengan Tab dan ~coretan~ serta ***speudō***.
[] Tugas doa malam
[x] Sudah selesai
MD;

        $html = $formatter->toSafeHtml($mixed);

        $this->assertStringContainsString('<blockquote><p>', $html);
        $this->assertStringContainsString('<strong>Bagaimana sikap kita dalam memaknai Natal?</strong>', $html);
        $this->assertStringContainsString('<em>Lukas 2 : 8 - 20</em>', $html);
        $this->assertStringContainsString('<strong><u>KESUKAAN BESAR</u></strong>', $html);
        $this->assertStringContainsString('class="nt-indent-1"', $html);
        $this->assertStringContainsString('<s>coretan</s>', $html);
        $this->assertStringContainsString('<strong><em>speudō</em></strong>', $html);
        $this->assertStringContainsString('class="nt-todo"', $html);
        $this->assertStringContainsString('class="nt-todo is-checked"', $html);
        $this->assertStringNotContainsString('**', $html);
    }

    public function test_it_preserves_safe_notion_blocks_and_blocks_unsafe_links(): void
    {
        $formatter = new RichTextFormatter;

        $html = <<<'HTML'
<div class="nt-callout nt-bg-yellow"><span class="nt-callout-icon">💡</span><div class="nt-callout-body"><p class="nt-c-blue nt-indent-2">Catatan penting <a href="https://aoccsemarang.org">AOCC</a> dan <a href="javascript:alert(1)">bahaya</a></p></div></div>
<details class="nt-toggle nt-toggle-h2" open><summary class="nt-toggle-summary">Toggle H2</summary><div class="nt-toggle-body"><p>Isi toggle</p></div></details>
<div class="nt-cols nt-cols-2"><div class="nt-col"><p>Kiri</p></div><div class="nt-col"><p>Kanan</p></div></div>
<p><span class="nt-comment" data-comment="Ref Lukas 2" title="Ref Lukas 2">Teks catatan</span> <span class="nt-math-inline">a^2 + b^2 = c^2</span></p>
HTML;

        $safe = $formatter->toSafeHtml($html);

        $this->assertStringContainsString('class="nt-callout nt-bg-yellow"', $safe);
        $this->assertStringContainsString('class="nt-c-blue nt-indent-2"', $safe);
        $this->assertStringContainsString('href="https://aoccsemarang.org"', $safe);
        $this->assertStringNotContainsString('javascript:', $safe);
        $this->assertStringContainsString('<details class="nt-toggle nt-toggle-h2" open>', $safe);
        $this->assertStringContainsString('class="nt-cols nt-cols-2"', $safe);
        $this->assertStringContainsString('data-comment="Ref Lukas 2"', $safe);
        $this->assertStringContainsString('class="nt-math-inline"', $safe);
    }
}
