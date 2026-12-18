<?php

namespace App\Support;

/**
 * Search and social snippets must not advertise a price before someone clicks.
 * Visible page copy can still show packages; this only cleans snippet fields.
 */
class SeoSnippet
{
    /** Remove euro/dollar amounts and "from €…" phrases from a snippet string. */
    public static function withoutPrices(?string $text): string
    {
        $text = (string) $text;
        $amount = '\d+(?:[.,]\d+)?';
        $text = preg_replace('/(?:from|dès|vanaf|ab)\s+(?:€\s*)?'.$amount.'\s*€?/iu', '', $text) ?? $text;
        $text = preg_replace('/€\s*'.$amount.'|'.$amount.'\s*€/u', '', $text) ?? $text;
        $text = preg_replace('/\$\s*'.$amount.'/u', '', $text) ?? $text;
        $text = preg_replace('/\s{2,}/u', ' ', $text) ?? $text;
        $text = preg_replace('/\s+([,.;:!?])/u', '$1', $text) ?? $text;
        $text = preg_replace('/,\s*,/u', ',', $text) ?? $text;
        $text = preg_replace('/\s+,/u', ',', $text) ?? $text;

        return trim($text, " \t\n\r\0\x0B,");
    }

    /** True when a snippet still contains a currency amount. */
    public static function containsPrice(?string $text): bool
    {
        return (bool) preg_match('/€|\$\s*\d|\d+\s*€|(?:from|dès)\s+\d/iu', (string) $text);
    }
}
