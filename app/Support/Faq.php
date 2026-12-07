<?php

namespace App\Support;

use Illuminate\Support\Facades\Log;

/**
 * Homepage contact-form FAQ. Answers are built from the English homepage
 * and the English price list. The /fr, /ar, and /tr pages do not use it.
 */
class Faq
{
    public static function text(string $lang = 'en'): array
    {
        $copy = config('faq.en');
        $items = [];

        foreach ($copy['items'] as $key => $question) {
            $answer = self::answer($key, 'en');
            $items[] = [
                'q' => $question,
                'a' => $answer,
                'wa' => $key === 'start',
            ];
        }

        $blob = $copy['kicker'].$copy['title'].implode('', array_column($items, 'q')).implode('', array_column($items, 'a'));

        return [
            'kicker' => $copy['kicker'],
            'title' => $copy['title'],
            'wa_label' => config('faq.en.wa_label'),
            'items' => $items,
            // FAQPage schema is only for answers with no open questions.
            'schema' => str_contains($blob, '[CONFIRM') ? null : true,
        ];
    }

    private static function answer(string $key, string $lang): string
    {
        $p = Pricing::text($lang);
        $business = $p['packages']['business'];
        $shop = $p['packages']['shop'];

        switch ($key) {
            case 'cost':
                return self::join([
                    $p['intro'],
                    self::packageLine('landing', $lang),
                    self::packageLine('business', $lang),
                    self::packageLine('shop', $lang),
                    $p['note'],
                    self::extraLine('fix', $lang),
                    self::extraLine('care', $lang),
                    self::snippet($lang, 'free_quote'),
                ]);
            case 'time':
                return self::join([
                    self::snippet($lang, 'why_fast'),
                    $p['packages']['landing']['name'].': '.Pricing::days(config('pricing.packages.landing.days'), $lang),
                    $business['name'].': '.Pricing::days(config('pricing.packages.business.days'), $lang),
                    $shop['name'].': '.Pricing::days(config('pricing.packages.shop.days'), $lang),
                    self::proofDays($lang),
                ]);
            case 'edit':
                return self::join([
                    self::feature($business['features'], 'Easy to edit yourself'),
                    self::feature($business['features'], 'Up to 5 pages'),
                    self::snippet($lang, 'why_edit'),
                    self::snippet($lang, 'wp'),
                ]);
            case 'languages':
                return self::join([
                    self::snippet($lang, 'why_lang'),
                ]);
            case 'changes':
                return self::join([
                    self::snippet($lang, 'process_design'),
                    self::snippet($lang, 'process_review'),
                ]);
            case 'after':
                $support = self::feature($shop['features'], '30 days of support');

                return self::join([
                    self::snippet($lang, 'process_launch'),
                    $support === '' ? '' : $shop['name'].': '.$support,
                    self::snippet($lang, 'care'),
                    self::extraLine('fix', $lang),
                    self::extraLine('care', $lang),
                    $p['extras']['care']['desc'],
                ]);
            case 'start':
                return self::join([
                    self::snippet($lang, 'contact_intro'),
                    self::snippet($lang, 'process_start'),
                    self::snippet($lang, 'free_quote'),
                ]);
        }

        throw new \InvalidArgumentException('Unknown FAQ item: '.$key);
    }

    /**
     * Pricing features are a list of sentences, not a keyed map.
     * Match a stable phrase so a reordered list still resolves.
     * A missing phrase is left out of the answer so the homepage stays up.
     */
    private static function feature(array $features, string $phrase): string
    {
        foreach ($features as $feature) {
            if (is_string($feature) && str_contains($feature, $phrase)) {
                return $feature;
            }
        }

        Log::warning('FAQ pricing feature is missing.', ['phrase' => $phrase]);

        return '';
    }

    /** "Landing page from €290 (5 days delivery)" using that language's price card. */
    private static function packageLine(string $key, string $lang): string
    {
        $p = Pricing::text($lang);
        $package = config('pricing.packages.'.$key);

        return $p['packages'][$key]['name'].' '.$p['from'].' '.Pricing::money($package['price'], $lang)
            .' ('.Pricing::days($package['days'], $lang).')';
    }

    private static function extraLine(string $key, string $lang): string
    {
        $p = Pricing::text($lang);
        $extra = config('pricing.extras.'.$key);

        return $p['extras'][$key]['name'].' '.$p['from'].' '.Pricing::money($extra['price'], $lang)
            .(!empty($extra['monthly']) ? $p['month'] : '');
    }

    /** Hero delivery range, e.g. "Live in 5–15 days". */
    private static function proofDays(string $lang): string
    {
        $days = array_column(config('pricing.packages'), 'days');
        $template = config('faq.en.proof_days');

        return str_replace([':min', ':max'], [(string) min($days), (string) max($days)], $template);
    }

    /** A sentence copied from the English homepage (config/faq.php). */
    private static function snippet(string $lang, string $key): string
    {
        return config('faq.en.snippets.'.$key);
    }

    private static function join(array $parts): string
    {
        $out = [];
        foreach ($parts as $part) {
            $part = trim((string) $part);
            if ($part === '') {
                continue;
            }
            if (!preg_match('/[.?!؟]$/u', $part)) {
                $part .= '.';
            }
            $out[] = $part;
        }

        return implode(' ', $out);
    }
}
