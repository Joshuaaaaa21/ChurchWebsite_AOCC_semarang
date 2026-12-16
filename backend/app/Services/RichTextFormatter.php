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
        'div',
        'span',
        'br',
        'strong',
        'em',
        'u',
        's',
        'mark',
        'code',
        'pre',
        'blockquote',
        'ul',
        'ol',
        'li',
        'hr',
        'a',
        'details',
        'summary',
        'table',
        'thead',
        'tbody',
        'tr',
        'th',
        'td',
        'aside',
    ];

    /**
     * Allowlisted Notion-style CSS classes.
     *
     * @var list<string>
     */
    private const ALLOWED_CLASSES = [
        'nt-block',
        'nt-callout',
        'nt-callout-icon',
        'nt-callout-body',
        'nt-code',
        'nt-toggle',
        'nt-toggle-summary',
        'nt-toggle-body',
        'nt-toggle-h1',
        'nt-toggle-h2',
        'nt-toggle-h3',
        'nt-todo',
        'nt-todo-box',
        'nt-todo-text',
        'is-checked',
        'nt-cols',
        'nt-cols-2',
        'nt-cols-3',
        'nt-cols-4',
        'nt-cols-5',
        'nt-col',
        'nt-table-wrap',
        'nt-table',
        'nt-toc',
        'nt-toc-title',
        'nt-toc-list',
        'nt-synced',
        'nt-synced-badge',
        'nt-math',
        'nt-math-inline',
        'nt-mention',
        'nt-comment',
        'nt-indent-1',
        'nt-indent-2',
        'nt-indent-3',
        'nt-indent-4',
        'nt-indent-5',
        'nt-indent-6',
        'nt-c-red',
        'nt-c-blue',
        'nt-c-green',
        'nt-c-yellow',
        'nt-c-orange',
        'nt-c-purple',
        'nt-c-pink',
        'nt-c-brown',
        'nt-c-gray',
        'nt-bg-red',
        'nt-bg-blue',
        'nt-bg-green',
        'nt-bg-yellow',
        'nt-bg-orange',
        'nt-bg-purple',
        'nt-bg-pink',
        'nt-bg-brown',
        'nt-bg-gray',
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

        // Normalize line endings
        $normalized = str_replace(["\r\n", "\r"], "\n", $input);

        if ($this->hasBlockHtmlStructure($normalized)) {
            $sanitized = $this->sanitizeHtmlFragment($normalized);

            return $this->upgradeResidualMarkdownInHtml($sanitized);
        }

        return $this->parseMarkdownToHtml($normalized);
    }

    /**
     * Only treat input as structured HTML if it has block-level HTML tags.
     * Raw Notion/Markdown text containing inline <u>...</u> must still go through the Markdown parser!
     */
    private function hasBlockHtmlStructure(string $value): bool
    {
        return (bool) preg_match(
            '/<\s*(p|div|h[1-6]|ul|ol|li|blockquote|hr|details|summary|pre|table|aside|section)\b[^>]*>/i',
            $value
        );
    }

    private function parseMarkdownToHtml(string $text): string
    {
        // Strip dangerous tags if present in plain/mixed input
        $text = (string) preg_replace('/<\s*(script|style|iframe|object|embed)\b[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $text);

        // Repair raw single-line pasted notes that contain inline block delimiters only if there are no newlines
        $lines = explode("\n", $text);
        $blocks = [];
        $count = count($lines);
        $i = 0;

        while ($i < $count) {
            $rawLine = rtrim($lines[$i]);
            $indentLevel = $this->detectIndentLevel($rawLine);
            $indentAttr = $indentLevel > 0 ? ' class="nt-indent-'.$indentLevel.'"' : '';
            $trimmed = trim($rawLine);

            if ($trimmed === '') {
                $i++;

                continue;
            }

            // Fenced code block: ```
            if (str_starts_with($trimmed, '```')) {
                $codeLines = [];
                $i++;

                while ($i < $count && ! str_starts_with(trim($lines[$i]), '```')) {
                    $codeLines[] = htmlspecialchars($lines[$i], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                    $i++;
                }

                if ($i < $count && str_starts_with(trim($lines[$i]), '```')) {
                    $i++;
                }

                $blocks[] = '<pre class="nt-code"><code>'.implode("\n", $codeLines).'</code></pre>';

                continue;
            }

            // Block math: $$ ... $$
            if (preg_match('/^\$\$(.+)\$\$$/', $trimmed, $mm) === 1) {
                $formula = htmlspecialchars(trim($mm[1]), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $blocks[] = '<div class="nt-math">'.$formula.'</div>';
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
                $blocks[] = "<h{$level}{$indentAttr}>".$this->formatInline($m[2])."</h{$level}>";
                $i++;

                continue;
            }

            // To-do list: [] item, [ ] item, [x] item
            if (preg_match('/^\[([ xX]?)\]\s+(.+)$/', $trimmed, $tm) === 1) {
                $checked = strtolower($tm[1]) === 'x';
                $checkedClass = $checked ? ' is-checked' : '';
                $indentClass = $indentLevel > 0 ? " nt-indent-{$indentLevel}" : '';
                $boxChar = $checked ? '&#10003;' : '';
                $blocks[] = '<div class="nt-todo'.$checkedClass.$indentClass.'" data-checked="'.($checked ? '1' : '0').'">'
                    .'<span class="nt-todo-box" aria-hidden="true">'.$boxChar.'</span>'
                    .'<span class="nt-todo-text">'.$this->formatInline($tm[2]).'</span>'
                    .'</div>';
                $i++;

                continue;
            }

            // Blockquote: | text or > text or " text (merge consecutive quote lines)
            if (preg_match('/^(?:\||>)\s?(.*)$/', $trimmed) === 1) {
                $quoteLines = [];

                while ($i < $count && preg_match('/^(?:\||>)\s?(.*)$/', trim($lines[$i]), $qm) === 1) {
                    $innerLine = trim($qm[1]);
                    if ($innerLine !== '') {
                        $quoteLines[] = $this->formatInline($innerLine);
                    }
                    $i++;
                }

                if ($quoteLines !== []) {
                    $blocks[] = '<blockquote'.$indentAttr.'><p>'.implode('<br>', $quoteLines).'</p></blockquote>';
                }

                continue;
            }

            // Unordered list: - item, * item, + item, • item
            if (preg_match('/^(?:[-*+•])\s+(.+)$/', $trimmed) === 1) {
                $items = [];

                while ($i < $count && preg_match('/^(?:[-*+•])\s+(.+)$/', trim($lines[$i]), $lm) === 1) {
                    $liIndent = $this->detectIndentLevel($lines[$i]);
                    $liAttr = $liIndent > 0 ? ' class="nt-indent-'.$liIndent.'"' : '';
                    $items[] = '<li'.$liAttr.'>'.$this->formatInline($lm[1]).'</li>';
                    $i++;
                }

                $blocks[] = '<ul>'.implode('', $items).'</ul>';

                continue;
            }

            // Ordered list: 1. item
            if (preg_match('/^\d+[.)]\s+(.+)$/', $trimmed) === 1) {
                $items = [];

                while ($i < $count && preg_match('/^\d+[.)]\s+(.+)$/', trim($lines[$i]), $om) === 1) {
                    $liIndent = $this->detectIndentLevel($lines[$i]);
                    $liAttr = $liIndent > 0 ? ' class="nt-indent-'.$liIndent.'"' : '';
                    $items[] = '<li'.$liAttr.'>'.$this->formatInline($om[1]).'</li>';
                    $i++;
                }

                $blocks[] = '<ol>'.implode('', $items).'</ol>';

                continue;
            }

            // Normal paragraph: preserve single Enter as <br>, split on blank line, indent change, or next block token
            $paraLines = [];
            $paraIndent = $indentLevel;

            while ($i < $count) {
                $curRaw = rtrim($lines[$i]);
                $curTrimmed = trim($curRaw);

                if ($curTrimmed === '') {
                    break;
                }

                if (
                    $paraLines !== []
                    && (
                        $this->detectIndentLevel($curRaw) !== $paraIndent
                        || str_starts_with($curTrimmed, '```')
                        || preg_match('/^(?:-{3,}|\*{3,}|_{3,})$/', $curTrimmed) === 1
                        || preg_match('/^#{1,3}\s+/', $curTrimmed) === 1
                        || preg_match('/^\[([ xX]?)\]\s+/', $curTrimmed) === 1
                        || preg_match('/^(?:\||>)\s?/', $curTrimmed) === 1
                        || preg_match('/^(?:[-*+•])\s+/', $curTrimmed) === 1
                        || preg_match('/^\d+[.)]\s+/', $curTrimmed) === 1
                    )
                ) {
                    break;
                }

                $paraLines[] = $this->formatInline($curTrimmed);
                $i++;
            }

            if ($paraLines !== []) {
                $pAttr = $paraIndent > 0 ? ' class="nt-indent-'.$paraIndent.'"' : '';
                $blocks[] = '<p'.$pAttr.'>'.implode('<br>', $paraLines).'</p>';
            }
        }

        return implode("\n", $blocks);
    }

    private function detectIndentLevel(string $line): int
    {
        if (preg_match('/^([ \t]+)/', $line, $m) !== 1) {
            return 0;
        }

        $prefix = $m[1];
        $tabs = substr_count($prefix, "\t");
        $spaces = strlen(str_replace("\t", '', $prefix));
        $level = $tabs + intdiv($spaces, 2);

        return min(6, max(0, $level));
    }

    private function formatInline(string $text): string
    {
        // Fix common overlapping Notion export patterns like <u>**TEXT</u>** or **<u>TEXT**</u>
        $text = (string) preg_replace('/<u>\s*\*\*([^\*\n]+?)<\/u>\s*\*\*/i', '**<u>$1</u>**', $text);
        $text = (string) preg_replace('/\*\*\s*<u>([^\*\n]+?)\*\*\s*<\/u>/i', '**<u>$1</u>**', $text);
        $text = (string) preg_replace('/<u>\s*\*([^\*\n]+?)<\/u>\s*\*/i', '*<u>$1</u>*', $text);

        // Temporarily tokenize valid inline <u>...</u> tags so htmlspecialchars preserves them safely
        $uTokens = [];
        $text = (string) preg_replace_callback(
            '/<u>([\s\S]*?)<\/u>/i',
            static function (array $m) use (&$uTokens): string {
                $key = '%%AOCC_U_'.count($uTokens).'%%';
                $uTokens[$key] = $m[1];

                return $key;
            },
            $text
        );

        $escaped = htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        // Restore <u>...</u> with its inner content also inline-formatted
        foreach ($uTokens as $key => $innerRaw) {
            $innerFormatted = $this->applyInlineMarkdown(
                htmlspecialchars($innerRaw, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
            );
            $escaped = str_replace($key, '<u>'.$innerFormatted.'</u>', $escaped);
        }

        return $this->applyInlineMarkdown($escaped);
    }

    private function applyInlineMarkdown(string $escaped): string
    {
        // Inline math: $$formula$$
        $escaped = (string) preg_replace('/\$\$([^$\n]+)\$\$/', '<span class="nt-math-inline">$1</span>', $escaped);
        // Inline code: `code`
        $escaped = (string) preg_replace('/`([^`\n]+)`/', '<code>$1</code>', $escaped);
        // Links: [label](https://...)
        $escaped = (string) preg_replace_callback(
            '/\[([^\[\]\n]+)\]\((https?:\/\/[^\s\)\"\'<>]+)\)/',
            static fn (array $m): string => '<a href="'.$m[2].'" target="_blank" rel="noopener noreferrer">'.$m[1].'</a>',
            $escaped
        );
        // Highlight: ==text==
        $escaped = (string) preg_replace('/==([^=\n]+)==/', '<mark>$1</mark>', $escaped);
        // Bold + Italic: ***text***
        $escaped = (string) preg_replace('/\*\*\*([^\*\n]+)\*\*\*/', '<strong><em>$1</em></strong>', $escaped);
        // Bold: **text** (supports nested *italic* or tags inside)
        $escaped = (string) preg_replace('/\*\*((?:(?!\*\*).)+?)\*\*/', '<strong>$1</strong>', $escaped);
        // Underline: __text__
        $escaped = (string) preg_replace('/__([^_\n]+)__/', '<u>$1</u>', $escaped);
        // Strikethrough: ~~text~~ or ~text~
        $escaped = (string) preg_replace('/~~([^~\n]+)~~/', '<s>$1</s>', $escaped);
        $escaped = (string) preg_replace('/(?<!~)~([^~\n]+)~(?!~)/', '<s>$1</s>', $escaped);
        // Italic: *text* (single asterisks not adjacent to another asterisk)
        $escaped = (string) preg_replace('/(?<!\*)\*([^\*\n]+?)\*(?!\*)/', '<em>$1</em>', $escaped);

        return $escaped;
    }

    private function sanitizeHtmlFragment(string $html): string
    {
        // Strip script/style/iframe blocks completely before parsing
        $cleaned = (string) preg_replace('/<\s*(script|style|iframe|object|embed)\b[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $html);

        // Preserve tabs inside text nodes by converting leading tabs/spaces in block lines when needed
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

    private function serializeChildren(DOMNode $parent, bool $inPre = false): string
    {
        $buffer = '';
        $parentTag = $parent instanceof DOMElement ? strtolower($parent->tagName) : '';
        $inlineTextParents = ['p', 'span', 'strong', 'em', 'b', 'i', 'u', 's', 'mark', 'a', 'li', 'td', 'th', 'summary', 'h1', 'h2', 'h3'];
        $preserveNewlinesAsBr = ! $inPre && in_array($parentTag, $inlineTextParents, true);

        foreach ($parent->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $textVal = $child->nodeValue ?? '';

                if ($inPre) {
                    $buffer .= htmlspecialchars($textVal, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

                    continue;
                }

                // Convert literal Tab characters to 4 non-breaking spaces so indentation shows reliably in HTML
                $textVal = str_replace("\t", "\u{00A0}\u{00A0}\u{00A0}\u{00A0}", $textVal);
                $escaped = htmlspecialchars($textVal, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

                if ($preserveNewlinesAsBr && str_contains($escaped, "\n")) {
                    $escaped = str_replace("\n", '<br>', $escaped);
                }

                $buffer .= $escaped;

                continue;
            }

            if (! $child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            // Drop dangerous or editor-chrome-only elements entirely
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'svg', 'textarea', 'select'], true)) {
                continue;
            }

            // Drop editor handle/controls chrome if accidentally submitted
            $rawClass = (string) $child->getAttribute('class');
            if (preg_match('/\bnt-editor-chrome\b/', $rawClass) === 1) {
                continue;
            }

            // Normalize legacy HTML tags to semantic equivalents
            $normalizedTag = match ($tag) {
                'b' => 'strong',
                'i' => 'em',
                'strike', 'del' => 's',
                'h4', 'h5', 'h6' => 'h3',
                default => $tag,
            };

            $safeClasses = $this->filterClasses($rawClass);

            // Convert plain wrapper <div> (without Notion structural classes) into <p>
            if ($normalizedTag === 'div' && ! $this->hasStructuralNotionClass($safeClasses)) {
                $normalizedTag = 'p';
            }

            if ($normalizedTag === 'br' || $normalizedTag === 'hr') {
                $buffer .= "<{$normalizedTag}>";

                continue;
            }

            $inner = $this->serializeChildren($child, $inPre || $normalizedTag === 'pre');

            if (! in_array($normalizedTag, self::ALLOWED_TAGS, true)) {
                $buffer .= $inner;

                continue;
            }

            // Avoid nested <p> inside <p> from contenteditable wrappers unless class carries color/indent
            if (
                $normalizedTag === 'p'
                && $safeClasses === []
                && preg_match('/^\s*<(?:p|h[1-3]|ul|ol|blockquote|hr|div|details|pre|table|aside)\b/i', $inner) === 1
            ) {
                $buffer .= $inner;

                continue;
            }

            // Keep intentional blank spacer paragraphs (<p><br></p>) and structural elements (td/th/todo-box/col)
            $preserveEmpty = in_array($normalizedTag, ['td', 'th'], true)
                || in_array('nt-todo-box', $safeClasses, true)
                || in_array('nt-callout-icon', $safeClasses, true)
                || in_array('nt-col', $safeClasses, true)
                || str_contains($inner, '<br>')
                || str_contains($inner, '<hr>');

            if (! $preserveEmpty && trim(strip_tags($inner)) === '') {
                continue;
            }

            $attrs = $this->buildSafeAttributes($child, $normalizedTag, $safeClasses);
            $buffer .= "<{$normalizedTag}{$attrs}>{$inner}</{$normalizedTag}>";
        }

        return $buffer;
    }

    /**
     * @return list<string>
     */
    private function filterClasses(string $rawClass): array
    {
        if (trim($rawClass) === '') {
            return [];
        }

        $tokens = preg_split('/\s+/', trim($rawClass)) ?: [];
        $valid = [];

        foreach ($tokens as $token) {
            if (in_array($token, self::ALLOWED_CLASSES, true) && ! in_array($token, $valid, true)) {
                $valid[] = $token;
            }
        }

        return $valid;
    }

    /**
     * @param  list<string>  $classes
     */
    private function hasStructuralNotionClass(array $classes): bool
    {
        foreach ($classes as $cls) {
            if (in_array($cls, [
                'nt-callout',
                'nt-callout-body',
                'nt-toggle-body',
                'nt-todo',
                'nt-cols',
                'nt-col',
                'nt-table-wrap',
                'nt-toc',
                'nt-synced',
                'nt-math',
            ], true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  list<string>  $safeClasses
     */
    private function buildSafeAttributes(DOMElement $el, string $tag, array $safeClasses): string
    {
        $parts = [];

        if ($safeClasses !== []) {
            $parts[] = 'class="'.implode(' ', $safeClasses).'"';
        }

        if (in_array($tag, ['h1', 'h2', 'h3'], true)) {
            $id = trim($el->getAttribute('id'));
            if ($id !== '' && preg_match('/^[a-z0-9][a-z0-9-]{0,60}$/', $id) === 1) {
                $parts[] = 'id="'.$id.'"';
            }
        }

        if ($tag === 'a') {
            $href = trim($el->getAttribute('href'));
            if ($this->isSafeUrl($href)) {
                $parts[] = 'href="'.htmlspecialchars($href, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'"';
                if (! str_starts_with($href, '#')) {
                    $parts[] = 'target="_blank"';
                    $parts[] = 'rel="noopener noreferrer"';
                }
            }
        }

        if ($tag === 'details' && $el->hasAttribute('open')) {
            $parts[] = 'open';
        }

        if ($tag === 'div' && in_array('nt-todo', $safeClasses, true)) {
            $checked = $el->getAttribute('data-checked') === '1' || in_array('is-checked', $safeClasses, true);
            $parts[] = 'data-checked="'.($checked ? '1' : '0').'"';
        }

        if ($tag === 'span' && in_array('nt-comment', $safeClasses, true)) {
            $comment = trim($el->getAttribute('data-comment') ?: $el->getAttribute('title'));
            if ($comment !== '') {
                $safeComment = htmlspecialchars($comment, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $parts[] = 'data-comment="'.$safeComment.'"';
                $parts[] = 'title="'.$safeComment.'"';
            }
        }

        return $parts === [] ? '' : ' '.implode(' ', $parts);
    }

    private function isSafeUrl(string $url): bool
    {
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '#')) {
            return preg_match('/^#[a-zA-Z0-9_-]+$/', $url) === 1;
        }

        $lower = strtolower($url);

        return str_starts_with($lower, 'https://')
            || str_starts_with($lower, 'http://')
            || str_starts_with($lower, 'mailto:');
    }

    /**
     * Upgrade any raw Notion/Markdown syntax that was pasted directly into <p> tags inside the WYSIWYG editor.
     */
    private function upgradeResidualMarkdownInHtml(string $html): string
    {
        // Repair overlapping <u>**TEXT</u>** inside HTML
        $html = (string) preg_replace('/<u>\s*\*\*([^\*\n<]+?)<\/u>\s*\*\*/i', '<strong><u>$1</u></strong>', $html);
        $html = (string) preg_replace('/\*\*\s*<u>([^\*\n<]+?)\*\*\s*<\/u>/i', '<strong><u>$1</u></strong>', $html);

        // Convert <p>### Heading</p>, <p>## Heading</p>, <p># Heading</p>
        $html = (string) preg_replace_callback(
            '/<p([^>]*)>(#{1,3})\s+([^<][\s\S]*?)<\/p>/i',
            static function (array $m): string {
                $level = strlen($m[2]);

                return "<h{$level}{$m[1]}>".trim($m[3])."</h{$level}>";
            },
            $html
        );

        // Convert <p>| Quote</p> or <p>&gt; Quote</p>
        $html = (string) preg_replace(
            '/<p([^>]*)>(?:\||&gt;)\s?([\s\S]*?)<\/p>/i',
            '<blockquote$1><p>$2</p></blockquote>',
            $html
        );

        // Convert <p>---</p>
        $html = (string) preg_replace('/<p[^>]*>\s*(?:-{3,}|\*{3,}|_{3,})\s*<\/p>/i', '<hr>', $html);

        // Convert residual inline markers safely outside HTML tags and outside <pre>/<code>
        $parts = preg_split('/(<[^>]+>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$html];
        $inCode = 0;

        foreach ($parts as $idx => $part) {
            if ($part === '') {
                continue;
            }

            if (str_starts_with($part, '<')) {
                if (preg_match('/^<(?:pre|code)\b/i', $part) === 1) {
                    $inCode++;
                } elseif (preg_match('/^<\/(?:pre|code)>/i', $part) === 1) {
                    $inCode = max(0, $inCode - 1);
                }

                continue;
            }

            if ($inCode > 0) {
                continue;
            }

            $parts[$idx] = $this->applyInlineMarkdown($part);
        }

        return implode('', $parts);
    }
}
