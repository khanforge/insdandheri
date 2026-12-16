<?php
declare(strict_types=1);

function sanitize_html(string $html): string {
    $html = trim($html);
    if ($html === '') return '';
    $html = preg_replace('#<\s*(script|style|iframe\s+src\s*=\s*["\']?javascript:|object|embed)[^>]*>.*?<\s*/\s*\1\s*>#is', '', $html) ?? $html;
    $html = preg_replace('#<\s*(script|style|object|embed)[^>]*/?\s*>#is', '', $html) ?? $html;
    $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;
    $html = preg_replace('/\s+(href|src)\s*=\s*("|\')\s*javascript:[^"\']*\2/i', ' $1="#"', $html) ?? $html;

    $allowed = '<h1><h2><h3><h4><h5><h6><p><br><hr><strong><b><em><i><u><s><ul><ol><li><blockquote><a><img><figure><figcaption><table><thead><tbody><tr><th><td><code><pre><span><div>';
    $html = strip_tags($html, $allowed);

    $html = preg_replace_callback('/<([a-z0-9]+)([^>]*)>/i', function ($m) {
        $tag = strtolower($m[1]); $attrs = $m[2];
        $allow = match ($tag) {
            'a'   => ['href','title','target','rel'],
            'img' => ['src','alt','width','height','loading'],
            'td','th' => ['colspan','rowspan'],
            default => [],
        };
        if (!$allow) return '<'.$tag.'>';
        $out = '';
        if (preg_match_all('/([a-z0-9-]+)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', $attrs, $mm, PREG_SET_ORDER)) {
            foreach ($mm as $a) {
                $n = strtolower($a[1]);
                if (in_array($n,$allow,true)) $out .= ' '.$n.'='.$a[2];
            }
        }
        return '<'.$tag.$out.'>';
    }, $html) ?? $html;
    return $html;
}
