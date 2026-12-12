<?php
/**
 * Server-side HTML sanitiser for post bodies.
 *
 * The editor cleans pasted markup in the browser, but that is a convenience for
 * the author, not a security control: anyone can POST whatever they like. This
 * runs on save and is the boundary that actually matters. It removes scripts,
 * event handlers and javascript: URLs so a stored XSS cannot reach visitors.
 */

/**
 * Strip everything that is not on the allow-list.
 * Returns clean HTML safe to print unescaped in an article body.
 */
function sanitize_post_html(string $html): string
{
    $html = trim($html);
    if ($html === '') {
        return '';
    }

    // Tag => attributes that may stay.
    $allowed = [
        'p' => [], 'br' => [], 'strong' => [], 'em' => [], 'u' => [], 's' => [],
        'h2' => ['id'], 'h3' => ['id'], 'h4' => ['id'],
        'ul' => [], 'ol' => [], 'li' => [],
        'blockquote' => [], 'hr' => [],
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'width', 'height', 'loading', 'decoding'],
        'table' => [], 'thead' => [], 'tbody' => [], 'tr' => [],
        'th' => ['colspan', 'rowspan'], 'td' => ['colspan', 'rowspan'],
        'figure' => [], 'figcaption' => [], 'code' => [], 'pre' => [],
        'div' => ['class'], 'span' => ['class'],
    ];

    $doc = new DOMDocument('1.0', 'UTF-8');

    // Parse as a fragment. The XML declaration forces UTF-8 handling so Hindi
    // or curly quotes in an article survive intact.
    $previous = libxml_use_internal_errors(true);
    $doc->loadHTML(
        '<?xml encoding="UTF-8"><div id="sma-root">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $root = $doc->getElementById('sma-root');
    if (!$root) {
        return '';
    }

    // Walk a static list, because the tree is modified during iteration.
    $walk = static function (DOMNode $node) use (&$walk, $allowed): void {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMComment) {
                $child->parentNode->removeChild($child);
                continue;
            }
            if (!$child instanceof DOMElement) {
                continue;   // text nodes are fine
            }

            $tag = strtolower($child->nodeName);

            // script/style and friends are removed with their contents
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'link', 'meta'], true)) {
                $child->parentNode->removeChild($child);
                continue;
            }

            if (!array_key_exists($tag, $allowed)) {
                // not allowed, but the text inside is: unwrap it
                $walk($child);
                while ($child->firstChild) {
                    $child->parentNode->insertBefore($child->firstChild, $child);
                }
                $child->parentNode->removeChild($child);
                continue;
            }

            // scrub attributes
            foreach (iterator_to_array($child->attributes ?? []) as $attr) {
                $name = strtolower($attr->nodeName);

                if (!in_array($name, $allowed[$tag], true)) {
                    $child->removeAttribute($attr->nodeName);
                    continue;
                }

                if ($name === 'href' || $name === 'src') {
                    $value = trim($attr->nodeValue ?? '');
                    // allow only safe schemes and site-relative paths
                    if (!preg_match('#^(https?://|mailto:|tel:|/|\#)#i', $value)) {
                        $child->removeAttribute($attr->nodeName);
                    }
                }
            }

            // an image that lost its src to the scheme check is just noise
            if ($tag === 'img' && trim((string) $child->getAttribute('src')) === '') {
                $child->parentNode->removeChild($child);
                continue;
            }

            $walk($child);
        }
    };

    $walk($root);

    // Serialise the children of the wrapper, not the wrapper itself.
    $out = '';
    foreach ($root->childNodes as $child) {
        $out .= $doc->saveHTML($child);
    }

    return trim($out);
}

/**
 * Build a plain-text excerpt from article HTML, for meta descriptions and cards.
 */
function excerpt_from_html(string $html, int $limit = 160): string
{
    // Insert a space where a block tag closed, otherwise "</h2><p>" would glue
    // the heading onto the first sentence: "TitleGround school runs...".
    $spaced = preg_replace('#</(p|h[1-6]|li|div|blockquote|tr|td|th|figcaption)>#i', ' ', $html) ?? $html;
    $spaced = preg_replace('#<(br|hr)\s*/?>#i', ' ', $spaced) ?? $spaced;

    $text = trim(preg_replace('/\s+/', ' ', strip_tags($spaced)) ?? '');
    if ($text === '') {
        return '';
    }
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    // cut on a word boundary so the summary does not end mid-word
    $cut = mb_substr($text, 0, $limit);
    $lastSpace = mb_strrpos($cut, ' ');
    if ($lastSpace !== false && $lastSpace > $limit * 0.6) {
        $cut = mb_substr($cut, 0, $lastSpace);
    }
    return rtrim($cut, ' .,;:') . '...';
}

/**
 * Clean and validate a custom JSON-LD schema pasted from an online schema
 * generator, for the post editor's "Custom schema (JSON-LD)" field.
 *
 * Authors typically copy the whole <script type="application/ld+json">...
 * </script> block a generator gives them, so both that and bare JSON are
 * accepted. Only the JSON itself is ever stored: never the surrounding
 * <script> tag, and never anything that fails to parse, since an invalid
 * or malicious value here would otherwise land straight in the page <head>.
 *
 * @return array{0: ?string, 1: ?string} [clean JSON string or null, error message or null]
 */
function clean_custom_schema(string $input): array
{
    $input = trim($input);
    if ($input === '') {
        return [null, null];
    }

    // Pull the JSON out if it's still wrapped in the <script> tag a
    // generator produced; otherwise assume the pasted text is bare JSON.
    if (preg_match('#<script[^>]*type=["\']application/ld\+json["\'][^>]*>(.*?)</script>#is', $input, $m)) {
        $input = trim($m[1]);
    } elseif (stripos($input, '<script') !== false) {
        // Something script-tag-shaped but not recognised as JSON-LD: refuse
        // it outright rather than guess, since this only ever reaches the
        // page as machine-readable data, never as markup.
        return [null, 'That does not look like a JSON-LD <script> block. Paste the schema JSON, with or without the surrounding <script> tag.'];
    }

    if ($input === '') {
        return [null, 'The schema was empty once the script tag was removed.'];
    }

    $decoded = json_decode($input, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
        return [null, 'That is not valid JSON: ' . json_last_error_msg() . '.'];
    }

    // Re-encode from the decoded value rather than storing the pasted text
    // verbatim, so what is saved is always well-formed JSON with no stray
    // characters (and, incidentally, always safe to print inside <script>
    // once escaped for output the same way the rest of the site's JSON-LD is).
    $clean = json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($clean === false) {
        return [null, 'That schema could not be re-encoded as JSON.'];
    }

    return [$clean, null];
}
