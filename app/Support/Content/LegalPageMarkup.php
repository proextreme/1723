<?php

namespace App\Support\Content;

/**
 * Turns the plain-text source of a legal page into the HTML stored in
 * `legal_pages.body_html`.
 *
 * Line syntax: `# ` heading, `## ` sub-heading, `- ` list item (consecutive
 * items share one list), anything else is a paragraph. `[text](url)` becomes a
 * link.
 */
class LegalPageMarkup
{
    public function toHtml(string $source): string
    {
        $html = '';
        $inList = false;

        foreach (preg_split('/\R/', $source) ?: [] as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $isItem = str_starts_with($line, '- ');

            if ($inList && ! $isItem) {
                $html .= "</ul>\n";
                $inList = false;
            }

            if ($isItem) {
                $html .= ($inList ? '' : "<ul>\n").'<li>'.$this->inline(substr($line, 2))."</li>\n";
                $inList = true;
            } elseif (str_starts_with($line, '## ')) {
                $html .= '<h3>'.$this->inline(substr($line, 3))."</h3>\n";
            } elseif (str_starts_with($line, '# ')) {
                $html .= '<h2>'.$this->inline(substr($line, 2))."</h2>\n";
            } else {
                $html .= '<p>'.$this->inline($line)."</p>\n";
            }
        }

        return $inList ? $html."</ul>\n" : $html;
    }

    private function inline(string $text): string
    {
        $escaped = e($text);

        return preg_replace(
            '/\[([^\]]+)\]\((https?:\/\/[^)\s]+)\)/',
            '<a href="$2" target="_blank" rel="noopener">$1</a>',
            $escaped,
        ) ?? $escaped;
    }
}
