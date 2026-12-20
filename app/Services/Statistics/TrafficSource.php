<?php

namespace App\Services\Statistics;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Macht aus Verweis, Kampagnen-Parameter und App-Browser eine lesbare Quelle wie „Google“ oder „Facebook“.
 */
class TrafficSource
{
    private const KNOWN = [
        'Google' => '(^|\.)google\.|googlequicksearchbox|^gclid$',
        'Facebook' => '(^|\.)(facebook\.com|fb\.com|fb\.me)$|^fb$|^facebook$|com\.facebook\.',
        'Instagram' => '(^|\.)instagram\.com$|^ig$|^instagram$|com\.instagram\.',
        'WhatsApp' => '(^|\.)(whatsapp\.com|wa\.me)$|^whatsapp$|com\.whatsapp',
        'YouTube' => '(^|\.)(youtube\.com|youtu\.be)$|^youtube$',
        'TikTok' => '(^|\.)tiktok\.com$|^tiktok$',
        'X' => '(^|\.)(t\.co|twitter\.com|x\.com)$|^twitter$',
        'Bing' => '(^|\.)bing\.com$|^bing$',
        'DuckDuckGo' => '(^|\.)duckduckgo\.com$',
        'Ecosia' => '(^|\.)ecosia\.org$',
        'Yahoo' => '(^|\.)yahoo\.',
        'ChatGPT' => '(^|\.)(chatgpt\.com|chat\.openai\.com)$',
    ];

    /** Null bedeutet: kein Hinweis auf eine fremde Seite. */
    public static function detect(Request $request): ?string
    {
        $utm = $request->query('utm_source');

        if (is_string($utm) && trim($utm) !== '') {
            return self::name(Str::lower(trim($utm)), Str::ucfirst(trim($utm)));
        }

        $referrer = (string) $request->headers->get('referer');
        $host = Str::lower((string) parse_url($referrer, PHP_URL_HOST));

        if ($host !== '' && $host !== Str::lower($request->getHost())) {
            $host = Str::chopStart($host, 'www.');

            return self::name($host, $host);
        }

        $agent = (string) $request->userAgent();

        return match (true) {
            // Die Apps schicken oft keinen Verweis mit, verraten sich aber über ihren eingebauten Browser.
            $host !== '' => null,
            str_contains($agent, 'Instagram') => 'Instagram',
            str_contains($agent, 'FBAN') || str_contains($agent, 'FBAV') || $request->has('fbclid') => 'Facebook',
            $request->has('gclid') => 'Google',
            default => null,
        };
    }

    private static function name(string $value, string $fallback): string
    {
        foreach (self::KNOWN as $name => $pattern) {
            if (preg_match('/'.$pattern.'/', $value)) {
                return $name;
            }
        }

        return Str::limit($fallback, 60, '');
    }
}
