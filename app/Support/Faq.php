<?php

namespace App\Support;

/**
 * Contact-form FAQ. Every answer is built from copy that is already on the
 * site (pricing packages, the process steps, and the translated landing text).
 */
class Faq
{
    public static function text(string $lang): array
    {
        $copy = config('faq.'.$lang) ?? config('faq.en');
        $lang = config('faq.'.$lang) ? $lang : 'en';
        $items = [];

        foreach ($copy['items'] as $key => $question) {
            $answer = self::answer($key, $lang);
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
            'wa_label' => $lang === 'en' ? config('faq.en.wa_label') : config('landing.'.$lang.'.btn_whatsapp'),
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
                    $business['features'][1],
                    $business['features'][0],
                    self::snippet($lang, 'why_edit'),
                    self::snippet($lang, 'wp'),
                ]);
            case 'languages':
                return self::join([
                    self::snippet($lang, 'why_lang'),
                    $business['name'].': '.$business['features'][4],
                ]);
            case 'changes':
                return self::join([
                    self::snippet($lang, 'process_design'),
                    self::snippet($lang, 'process_review'),
                ]);
            case 'after':
                return self::join([
                    self::snippet($lang, 'process_launch'),
                    $shop['name'].': '.$shop['features'][5],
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
        $template = $lang === 'en'
            ? config('faq.en.proof_days')
            : config('landing.'.$lang.'.proof_days');

        return str_replace([':min', ':max'], [(string) min($days), (string) max($days)], $template);
    }

    /**
     * A sentence already published on the page. English lives in config/faq.php
     * (copied from home.blade.php). Other languages come from config/landing.php.
     */
    private static function snippet(string $lang, string $key): string
    {
        if ($lang === 'en') {
            return config('faq.en.snippets.'.$key);
        }

        $t = config('landing.'.$lang);

        switch ($key) {
            case 'why_fast': return $t['why'][0];
            case 'why_edit': return $t['why'][2];
            case 'why_lang': return $t['why'][3];
            case 'wp': return $t['services'][4][1];
            case 'care': return $t['services'][5][1];
            case 'process_design': return $t['process'][1][1];
            case 'process_review': return $t['process'][2][1];
            case 'process_launch': return $t['process'][3][1];
            case 'process_start': return $t['process'][0][1];
            case 'contact_intro': return $t['contact_text'];
            case 'free_quote': return $t['f_note'];
        }

        throw new \InvalidArgumentException('Unknown FAQ snippet: '.$key);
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
