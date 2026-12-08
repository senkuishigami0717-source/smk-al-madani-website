<?php

namespace App\Support;

class Html
{
    /**
     * Sanitize rich text coming from the CMS.
     */
    public static function clean(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $allowed = '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><blockquote><a>';
        $clean = strip_tags($html, $allowed);

        $clean = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        $clean = preg_replace('/\sstyle\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
        $clean = preg_replace('/(href|src)\s*=\s*(["\'])\s*(javascript|data):[^"\']*\2/i', '$1="#"', $clean) ?? $clean;
        $clean = preg_replace('/<a\s+([^>]*?)>/i', '<a $1 rel="noopener noreferrer">', $clean) ?? $clean;
        $clean = str_replace('rel="noopener noreferrer" rel="noopener noreferrer"', 'rel="noopener noreferrer"', $clean);

        return $clean;
    }

    public static function text(?string $html, int $limit = 160): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', strip_tags($html ?? '')) ?? '');

        return \Illuminate\Support\Str::limit($text, $limit);
    }
}
