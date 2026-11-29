<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use Illuminate\Support\Str;

/**
 * Cleans CKEditor content (much of it pasted from other sites with inline fonts,
 * colours and wrappers) so it inherits the site typography, and extracts what the
 * templates need for SEO:
 *  - the first <h1> becomes the page H1 (pages must have exactly one H1)
 *  - h2/h3 get stable ids for a table of contents / jump links
 *  - question headings under a "FAQ" heading are returned for FAQPage schema
 *  - images lazy-load, external links get rel="noopener"
 */
class ContentHtml
{
    private const ALLOWED = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'a', 'ul', 'ol', 'li', 'h2', 'h3', 'h4', 'h5', 'h6',
        'blockquote', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'img', 'figure', 'figcaption', 'hr', 'sup', 'sub', 'iframe'];
    private const UNWRAP = ['div', 'span', 'font', 'section', 'article', 'main', 'header', 'footer', 'center', 'small', 'big', 'mark', 'abbr', 'cite', 'del', 'ins', 's', 'label'];

    public static function prepare(?string $html): array
    {
        $result = ['h1' => null, 'html' => '', 'toc' => [], 'faqs' => [], 'words' => 0];
        $html = trim((string) $html);
        if ($html === '') return $result;

        $doc = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        $root = $doc->getElementById('__root');
        if (!$root) return $result + ['html' => $html];

        // 1) Page H1 from the first <h1>; demote any others
        $xpath = new DOMXPath($doc);
        foreach (iterator_to_array($xpath->query('.//h1', $root)) as $i => $h1) {
            if ($i === 0) {
                $result['h1'] = self::text($h1);
                $h1->parentNode->removeChild($h1);
            } else {
                self::rename($h1, 'h2');
            }
        }

        // 2) Strip presentation; unwrap layout wrappers; drop scripts/styles
        self::clean($root);

        // 3) Headings: ids for TOC; drop empty ones
        $used = [];
        foreach (iterator_to_array($xpath->query('.//h2|.//h3', $root)) as $h) {
            $text = self::text($h);
            if ($text === '') { $h->parentNode->removeChild($h); continue; }
            $id = Str::slug(Str::limit($text, 60, '')) ?: 'section';
            $base = $id; $n = 2;
            while (isset($used[$id])) $id = $base . '-' . $n++;
            $used[$id] = true;
            $h->setAttribute('id', $id);
            if ($h->nodeName === 'h2') $result['toc'][] = ['id' => $id, 'text' => $text];
        }

        // 4) Media + links
        foreach (iterator_to_array($xpath->query('.//img', $root)) as $img) {
            $img->setAttribute('loading', 'lazy');
            $img->setAttribute('decoding', 'async');
            if (!$img->hasAttribute('alt')) $img->setAttribute('alt', '');
        }
        foreach (iterator_to_array($xpath->query('.//iframe', $root)) as $f) {
            $src = $f->getAttribute('src');
            if (!preg_match('#^https://(www\.)?(youtube(-nocookie)?\.com|player\.vimeo\.com|www\.google\.com/maps)#', $src)) {
                $f->parentNode->removeChild($f);
                continue;
            }
            $f->setAttribute('loading', 'lazy');
            $f->setAttribute('class', 'embed');
        }
        foreach (iterator_to_array($xpath->query('.//a[@href]', $root)) as $a) {
            $href = $a->getAttribute('href');
            if (preg_match('#^https?://#i', $href) && !str_contains($href, parse_url(config('app.url'), PHP_URL_HOST) ?: 'fabaesthetics.in')) {
                $a->setAttribute('rel', 'noopener');
                $a->setAttribute('target', '_blank');
            }
        }
        foreach (iterator_to_array($xpath->query('.//table', $root)) as $t) {
            $wrap = $doc->createElement('div');
            $wrap->setAttribute('class', 'table-wrap');
            $t->parentNode->replaceChild($wrap, $t);
            $wrap->appendChild($t);
        }

        $result['faqs'] = self::extractFaqs($root);

        $out = '';
        foreach ($root->childNodes as $child) $out .= $doc->saveHTML($child);
        $out = preg_replace('#<p>(\s|&nbsp;|\xc2\xa0)*</p>#u', '', $out);
        $result['html'] = trim($out);
        $result['words'] = str_word_count(strip_tags($result['html']));
        return $result;
    }

    private static function clean(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->nodeName);
                if (in_array($tag, ['script', 'style', 'noscript', 'form', 'input', 'button', 'select', 'textarea', 'svg', 'link', 'meta'], true)) {
                    $node->removeChild($child);
                    continue;
                }
                self::clean($child);
                if (in_array($tag, self::UNWRAP, true) || !in_array($tag, self::ALLOWED, true)) {
                    // Turn wrapper divs into paragraphs only if they hold bare text; otherwise unwrap
                    while ($child->firstChild) $node->insertBefore($child->firstChild, $child);
                    $node->removeChild($child);
                    continue;
                }
                $keep = match ($tag) {
                    'a'      => ['href', 'title', 'target', 'rel'],
                    'img'    => ['src', 'alt', 'width', 'height', 'title'],
                    'iframe' => ['src', 'title', 'allow', 'allowfullscreen'],
                    'td', 'th' => ['colspan', 'rowspan'],
                    'ol'     => ['start', 'type'],
                    default  => [],
                };
                foreach (iterator_to_array($child->attributes) as $attr) {
                    if (!in_array($attr->nodeName, $keep, true)) $child->removeAttribute($attr->nodeName);
                }
                // Headings wrapped entirely in <strong> → plain heading
                if (preg_match('/^h[2-6]$/', $tag) && $child->childNodes->length === 1 && in_array($child->firstChild->nodeName, ['strong', 'b'], true)) {
                    $inner = $child->firstChild;
                    while ($inner->firstChild) $child->insertBefore($inner->firstChild, $inner);
                    $child->removeChild($inner);
                }
            }
        }
    }

    /** Question/answer pairs that follow a heading mentioning FAQ / frequently asked. */
    private static function extractFaqs(DOMElement $root): array
    {
        $faqs = [];
        $inFaq = false;
        $current = null;
        foreach ($root->childNodes as $node) {
            if (!$node instanceof DOMElement) continue;
            $tag = $node->nodeName;
            $text = self::text($node);
            $isHeading = (bool) preg_match('/^h[2-6]$/', $tag);
            $boldOnly = $tag === 'p' && $node->firstChild && in_array($node->firstChild->nodeName, ['strong', 'b'], true)
                && trim(self::text($node->firstChild)) === $text;

            if ($isHeading && preg_match('/\bfaqs?\b|frequently asked/i', $text)) {
                $inFaq = true;
                $current = null;
                continue;
            }
            if (!$inFaq) continue;
            if (($isHeading || $boldOnly || $tag === 'p') && str_ends_with($text, '?') && mb_strlen($text) < 220 && ($isHeading || $boldOnly || mb_strlen($text) < 160)) {
                if ($current && $current['a'] !== '') $faqs[] = $current;
                $current = ['q' => preg_replace('/^(q\d*[.:)]|\d+[.)])\s*/i', '', $text), 'a' => ''];
                continue;
            }
            if ($tag === 'h2') { $inFaq = false; continue; } // next major section
            if ($current && in_array($tag, ['p', 'ul', 'ol'], true)) {
                $current['a'] = trim($current['a'] . ' ' . preg_replace('/^(a\d*[.:)]|ans[.:])\s*/i', '', $text));
            }
        }
        if ($current && $current['a'] !== '') $faqs[] = $current;
        return array_slice($faqs, 0, 12);
    }

    private static function rename(DOMElement $el, string $tag): void
    {
        $new = $el->ownerDocument->createElement($tag);
        while ($el->firstChild) $new->appendChild($el->firstChild);
        $el->parentNode->replaceChild($new, $el);
    }

    private static function text(DOMNode $node): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(str_replace("\xc2\xa0", ' ', $node->textContent), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }
}
