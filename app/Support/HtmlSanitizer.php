<?php

namespace App\Support;

class HtmlSanitizer
{
    public static function clean(?string $html): ?string
    {
        if ($html === null || $html === '') {
            return $html;
        }

        // Buang elemen berbahaya beserta isinya.
        $html = preg_replace('#<\s*(script|style|object|embed|form|base)\b[^>]*>.*?<\s*/\s*\1\s*>#is', '', $html);
        $html = preg_replace('#<\s*(script|style|object|embed|form|base)\b[^>]*/?>#is', '', $html);

        // Buang atribut event handler: onclick, onerror, onload, dst.
        $html = preg_replace('#\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)#is', '', $html);

        // Netralkan URL javascript:/data: pada href/src/action.
        $html = preg_replace(
            '#\s(href|src|xlink:href|action)\s*=\s*("\s*(javascript|vbscript|data)\s*:[^"]*"|\'\s*(javascript|vbscript|data)\s*:[^\']*\'|(javascript|vbscript|data):[^\s>]*)#is',
            ' $1="#"',
            $html
        );

        return trim((string) $html);
    }
}
