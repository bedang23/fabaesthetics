<?php

namespace App\Support;

/**
 * Banned-term checks and rewrites (see config/compliance.php).
 */
class Compliance
{
    private const WS = '(?:\s|&nbsp;|&#160;|\x{00A0})+';

    /** @return string[] banned terms found in $text (any case, anywhere, including URLs). */
    public static function find(?string $text): array
    {
        $text = html_entity_decode((string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return array_values(array_filter(config('compliance.banned_terms', []), fn ($t) => stripos($text, $t) !== false));
    }

    /** Human-readable error for the admin forms, or null when clean. */
    public static function error(array $fields): ?string
    {
        $found = [];
        foreach ($fields as $label => $value) {
            foreach (self::find(is_array($value) ? implode(' ', $value) : $value) as $t) $found[$t][] = $label;
        }
        if (!$found) return null;
        $parts = array_map(fn ($t, $where) => '“' . $t . '” (in ' . implode(', ', array_unique($where)) . ')', array_keys($found), $found);
        return 'Not allowed on the website under medical advertising rules: ' . implode('; ', $parts)
            . '. Use a generic description instead, e.g. “anti-wrinkle injections”.';
    }

    /** Rewrite plain text (titles, descriptions, FAQ JSON). */
    /** @param string $context text that precedes $text in the same block (decides sentence-start capitals) */
    public static function rewriteText(?string $text, string $context = ''): ?string
    {
        if ($text === null || $text === '') return $text;
        foreach (config('compliance.rules', []) as $pattern => $replacement) {
            $regex = str_replace('_', self::WS, $pattern) . 'iu';
            $text = preg_replace_callback($regex, function ($m) use ($replacement, $text, $context) {
                [$match, $offset] = $m[0];
                $out = preg_replace_callback('/\$(\d)/', fn ($g) => $m[(int) $g[1]][0] ?? '', $replacement);
                // Capitalise only at the start of a block, sentence or quote
                $before = rtrim(str_replace(['&nbsp;', "\u{00A0}"], ' ', $context . substr($text, 0, $offset)));
                $sentenceStart = $before === '' || preg_match('/[.!?:‘“"(*]$/u', $before) || preg_match('/&lsquo;$|&ldquo;$/', $before);
                // Title Case phrase ("Botox Care Guide", "Botox Injection") → "Anti-Wrinkle Care Guide"
                $after = ltrim(str_replace(['&nbsp;', "\u{00A0}"], ' ', substr($text, $offset + strlen($match))));
                $titleCase = preg_match('/^\p{Lu}\p{Ll}/u', $after) || preg_match('/^\p{Lu}/u', $m[1][0] ?? '');
                if ($out !== '' && $titleCase && ctype_upper(substr($match, 0, 1))) {
                    return preg_replace_callback('/(^|[\s-])(\p{Ll})/u', fn ($w) => $w[1] . mb_strtoupper($w[2]), $out);
                }
                if ($out !== '' && $sentenceStart && ctype_upper(substr($match, 0, 1))) $out = mb_strtoupper(mb_substr($out, 0, 1)) . mb_substr($out, 1);
                return $out;
            }, $text, -1, $count, PREG_OFFSET_CAPTURE);
        }
        return $text;
    }

    /**
     * Rewrite HTML: text between tags goes through the rules; links whose URL contains a banned term
     * are re-pointed (internal) or unwrapped (external); alt/title attributes are rewritten.
     */
    public static function rewriteHtml(?string $html): ?string
    {
        if ($html === null || $html === '') return $html;
        $internal = '~^(https?://(www\.)?fabaesthetics\.in)?/~i';

        $html = preg_replace_callback('~<a\b([^>]*)\bhref="([^"]*)"([^>]*)>(.*?)</a>~is', function ($m) use ($internal) {
            if (!self::find($m[2])) return $m[0];
            if (preg_match($internal, $m[2])) return '<a' . $m[1] . 'href="' . self::rewriteSlug($m[2]) . '"' . $m[3] . '>' . $m[4] . '</a>';
            return $m[4]; // external page about a banned product: keep the words, drop the link
        }, $html);

        $parts = preg_split('~(<[^>]*>)~', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        $context = ''; // text so far in the current block; inline tags (<strong>, <a> …) don't start a sentence
        foreach ($parts as $i => $part) {
            if ($part === '') continue;
            if ($part[0] === '<') {
                if (preg_match('~^</?(p|h[1-6]|li|ul|ol|div|br|td|th|tr|table|blockquote|section)\b~i', $part)) $context = '';
                $parts[$i] = preg_replace_callback('~\b(alt|title)="([^"]*)"~i', fn ($a) => $a[1] . '="' . self::rewriteText($a[2]) . '"', $part);
            } else {
                $parts[$i] = self::rewriteText($part, $context);
                $context .= $part;
            }
        }
        $html = implode('', $parts);
        return preg_replace('~<p[^>]*>(\s|&nbsp;)*</p>\s*~i', '', $html); // paragraphs emptied by a rule
    }

    public static function rewriteSlug(string $slug): string
    {
        foreach (config('compliance.slug_replacements', []) as $from => $to) {
            $slug = preg_replace('~' . preg_quote($from, '~') . '~i', $to, $slug);
        }
        return $slug;
    }

    /** Title Case for the hyphenated replacement in titles: "Anti-wrinkle Treatment" → "Anti-Wrinkle Treatment". */
    public static function titleCase(?string $title): ?string
    {
        return $title === null ? null : preg_replace_callback('~\banti-wrinkle\b~i', fn () => 'Anti-Wrinkle', $title);
    }
}
