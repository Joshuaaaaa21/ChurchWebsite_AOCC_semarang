<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class RichTextFormatter
{
    /**
     * Allowlisted semantic HTML tags safe to render in Sermon rich-text output.
     *
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'h1',
        'h2',
        'h3',
        'p',
        'br',
        'strong',
        'em',
        'u',
        's',
        'mark',
        'code',
        'blockquote',
        'ul',
        'ol',
        'li',
        'hr',
    ];

    /**
     * Convert raw Markdown/Notion shortcuts or WYSIWYG HTML into clean, XSS-safe HTML.
     */
    public function toSafeHtml(?string $raw): string
    {
        $input = trim((string) $raw);

        if ($input === '') {
            return '';
        }

        // Normalize Windows line endings
        $normalized = str_replace(["\r\n", "\r"], "\n", $input);

        if ($this->looksLikeHtml($normalized)) {
            $sanitized = $this->sanitizeHtmlFragment($normalized);

            return $this->upgradeResidualMarkdownInHtml($sanitized);
        }

        return $this->parseMarkdownToHtml($normalized);
    }

    private function looksLikeHtml(string $value): bool
    {
        return (bool) preg_match('/<\s*(p|div|h[1-6]|br|ul|ol|li|blockquote|strong|b|em|i|u|s|strike|del|mark|code|hr|span)\b[^>]*>/i', $value);
    }

    private function parseMarkdownToHtml(string $text): string
    {
        $lines = explode("\n", $text);
        $blocks = [];
        $count = count($lines);
        $i = 0;

        while ($i < $count) {
            $line = rtrim($lines[$i]);
            $trimmed = trim($line);

            if ($trimmed === '') {
                $i++;

                continue;
            }

            // Horizontal divider: --- or *** or ___
            if (preg_match('/^(?:-{3,}|\*{3,}|_{3,})$/', $trimmed) === 1) {
                $blocks[] = '<hr>';
                $i++;

                continue;
            }

            // Headings: ### , ## , #
            if (preg_match('/^(#{1,3})\s+(.+)$/', $trimmed, $m) === 1) {
                $level = strlen($m[1]);
                $blocks[] = "<h{$level}>".$this->formatInline($m[2])."</h{$level}>";
                $i++;

                continue;
            }

            // Blockquote: | text or > text (merge consecutive quote lines)
            if (preg_match('/^(?:\||>)\s?(.*)$/', $trimmed) === 1) {
                $quoteLines = [];

                while ($i < $count && preg_match('/^(?:\||>)\s?(.*)$/', trim($lines[$i]), $qm) === 1) {
                    $quoteLines[] = $this->formatInline($qm[1]);
                    $i++;
                }

                $blocks[] = '<blockquote><p>'.implode('<br>', $quoteLines).'</p></blockquote>';

                continue;
            }

            // Unordered list: - item or * item or • item
            if (preg_match('/^(?:[-*•])\s+(.+)$/', $trimmed) === 1) {
                $items = [];

                while ($i < $count && preg_match('/^(?:[-*•])\s+(.+)$/', trim($lines[$i]), $lm) === 1) {
                    $items[] = '<li>'.$this->formatInline($lm[1]).'</li>';
                    $i++;
                }

                $blocks[] = '<ul>'.implode('', $items).'</ul>';

                continue;
            }

            // Ordered list: 1. item
            if (preg_match('/^\d+[.)]\s+(.+)$/', $trimmed) === 1) {
                $items = [];

                while ($i < $count && preg_match('/^\d+[.)]\s+(.+)$/', trim($lines[$i]), $om) === 1) {
                    $items[] = '<li>'.$this->formatInline($om[1]).'</li>';
                    $i++;
                }

                $blocks[] = '<ol>'.implode('', $items).'</ol>';

                continue;
            }

            // Normal paragraph: preserve single Enter as <br>, split on blank line or next block token
            $paraLines = [];

            while ($i < $count) {
                $curTrimmed = trim($lines[$i]);

                if ($curTrimmed === '') {
                    break;
                }

                if (
                    $paraLines !== []
                    && (
                        preg_match('/^(?:-{3,}|\*{3,}|_{3,})$/', $curTrimmed) === 1
                        || preg_match('/^#{1,3}\s+/', $curTrimmed) === 1
                        || preg_match('/^(?:\||>)\s?/', $curTrimmed) === 1
                        || preg_match('/^(?:[-*•])\s+/', $curTrimmed) === 1
                        || preg_match('/^\d+[.)]\s+/', $curTrimmed) === 1
                    )
                ) {
                    break;
                }

                $paraLines[] = $this->formatInline($curTrimmed);
                $i++;
            }

            if ($paraLines !== []) {
                $blocks[] = '<p>'.implode('<br>', $paraLines).'</p>';
            }
        }

        return implode("\n", $blocks);
    }

    private function formatInline(string $text): string
    {
        $escaped = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        // Inline code: `code`
        $escaped = (string) preg_replace('/`([^`\n]+)`/', '<code>$1</code>', $escaped);
        // Highlight: ==text==
        $escaped = (string) preg_replace('/==([^=\n]+)==/', '<mark>$1</mark>', $escaped);
        // Bold: **text**
        $escaped = (string) preg_replace('/\*\*([^\*\n]+)\*\*/', '<strong>$1</strong>', $escaped);
        // Underline: __text__
        $escaped = (string) preg_replace('/__([^_\n]+)__/', '<u>$1</u>', $escaped);
        // Strikethrough: ~~text~~
        $escaped = (string) preg_replace('/~~([^~\n]+)~~/', '<s>$1</s>', $escaped);
        // Italic: *text* (single asterisks not adjacent to another asterisk)
        $escaped = (string) preg_replace('/(?<!\*)\*([^\*\n]+)\*(?!\*)/', '<em>$1</em>', $escaped);

        return $escaped;
    }

    private function sanitizeHtmlFragment(string $html): string
    {
        // Strip script/style blocks completely before parsing
        $cleaned = (string) preg_replace('/<\s*(script|style|iframe|object|embed)\b[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $html);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $previousErrors = libxml_use_internal_errors(true);

        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="aocc-root">'.$cleaned.'</div></body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        $root = $dom->getElementById('aocc-root');

        if (! $root instanceof DOMElement) {
            return $this->parseMarkdownToHtml(strip_tags($cleaned));
        }

        $output = $this->serializeChildren($root);

        return trim($output);
    }

    private function serializeChildren(DOMNode $parent): string
    {
        $buffer = '';

        foreach ($parent->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $buffer .= htmlspecialchars($child->nodeValue ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

                continue;
            }

            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            // Drop dangerous elements entirely
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'svg'], true)) {
                continue;
            }

            // Normalize legacy HTML tags to semantic equivalents
            $normalizedTag = match ($tag) {
                'b' => 'strong',
                'i' => 'em',
                'strike', 'del' => 's',
                'h4', 'h5', 'h6' => 'h3',
                'div' => 'p',
                default => $tag,
            };

            if ($normalizedTag === 'br' || $normalizedTag === 'hr') {
                $buffer .= "<{$normalizedTag}>";

                continue;
            }

            $inner = $this->serializeChildren($child);

            if (! in_array($normalizedTag, self::ALLOWED_TAGS, true)) {
                $buffer .= $inner;

                continue;
            }

            // Avoid nested <p> inside <p> from contenteditable divs
            if ($normalizedTag === 'p' && preg_match('/^\s*<(?:p|h[1-3]|ul|ol|blockquote|hr)\b/i', $inner) === 1) {
                $buffer .= $inner;

                continue;
            }

            if (trim(strip_tags($inner)) === '' && ! str_contains($inner, '<br>') && ! str_contains($inner, '<hr>')) {
                continue;
            }

            $buffer .= "<{$normalizedTag}>{$inner}</{$normalizedTag}>";
        }

        return $buffer;
    }

    /**
     * Upgrade any raw Notion/Markdown syntax that was pasted directly into <p> tags inside the WYSIWYG editor.
     */
    private function upgradeResidualMarkdownInHtml(string $html): string
    {
        // Convert <p>### Heading</p>, <p>## Heading</p>, <p># Heading</p>
        $html = (string) preg_replace_callback(
            '/<p>(#{1,3})\s+([^<][\s\S]*?)<\/p>/i',
            static function (array $m): string {
                $level = strlen($m[1]);

                return "<h{$level}>".trim($m[2])."</h{$level}>";
            },
            $html
        );

        // Convert <p>| Quote</p> or <p>&gt; Quote</p>
        $html = (string) preg_replace(
            '/<p>(?:\||&gt;)\s?([\s\S]*?)<\/p>/i',
            '<blockquote><p>$1</p></blockquote>',
            $html
        );

        // Convert <p>---</p>
        $html = (string) preg_replace('/<p>\s*(?:-{3,}|\*{3,}|_{3,})\s*<\/p>/i', '<hr>', $html);

        // Convert residual inline markers (**bold**, __underline__, ~~strike~~, ==mark==, *italic*) safely outside HTML tags
        $parts = preg_split('/(<[^>]+>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$html];

        foreach ($parts as $idx => $part) {
            if ($part === '' || str_starts_with($part, '<')) {
                continue;
            }

            $part = (string) preg_replace('/`([^`\n]+)`/', '<code>$1</code>', $part);
            $part = (string) preg_replace('/==([^=\n]+)==/', '<mark>$1</mark>', $part);
            $part = (string) preg_replace('/\*\*([^\*\n]+)\*\*/', '<strong>$1</strong>', $part);
            $part = (string) preg_replace('/__([^_\n]+)__/', '<u>$1</u>', $part);
            $part = (string) preg_replace('/~~([^~\n]+)~~/', '<s>$1</s>', $part);
            $part = (string) preg_replace('/(?<!\*)\*([^\*\n]+)\*(?!\*)/', '<em>$1</em>', $part);
            $parts[$idx] = $part;
        }

        return implode('', $parts);
    }
}
