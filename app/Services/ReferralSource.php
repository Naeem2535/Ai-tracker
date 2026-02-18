<?php

namespace App\Services;

/**
 * Referral / Source tracking: derive friendly source label from UTM params or referrer URL.
 * e.g. Facebook, LinkedIn, Google Search, Direct
 */
class ReferralSource
{
    /** Known domains -> display label */
    protected static array $domainLabels = [
        'facebook.com'   => 'Facebook',
        'fb.com'         => 'Facebook',
        'm.facebook.com' => 'Facebook',
        'linkedin.com'   => 'LinkedIn',
        'lnkd.in'        => 'LinkedIn',
        'twitter.com'    => 'Twitter',
        'x.com'          => 'Twitter',
        'instagram.com'  => 'Instagram',
        'youtube.com'    => 'YouTube',
        'tiktok.com'     => 'TikTok',
        'whatsapp.com'   => 'WhatsApp',
        'wa.me'          => 'WhatsApp',
        'google.com'     => 'Google',
        'google.co.uk'   => 'Google',
        'google.pk'      => 'Google',
        'google.com.pk'  => 'Google',
        'bing.com'       => 'Bing',
        'yahoo.com'      => 'Yahoo',
        'duckduckgo.com' => 'DuckDuckGo',
        'reddit.com'     => 'Reddit',
        'pinterest.com'  => 'Pinterest',
        'telegram.org'   => 'Telegram',
        't.me'           => 'Telegram',
    ];

    /**
     * Get human-readable source label from UTM source + referrer URL.
     * Priority: utm_source (if set) -> referrer domain -> "Direct"
     */
    public static function getSourceLabel(?string $referrerUrl, ?string $utmSource, ?string $utmMedium = null): string
    {
        if (!empty($utmSource)) {
            $label = self::labelFromUtmSource($utmSource);
            if ($utmMedium) {
                $medium = strtolower($utmMedium);
                if (in_array($medium, ['cpc', 'ppc', 'paid'], true)) {
                    return $label . ' (Paid)';
                }
                if ($medium === 'organic') {
                    return $label . ' (Organic)';
                }
            }
            return $label;
        }

        if (!empty($referrerUrl)) {
            $host = self::extractHost($referrerUrl);
            if ($host) {
                $label = self::labelFromDomain($host);
                if ($label !== 'Other') {
                    return $label;
                }
                return $host;
            }
        }

        return 'Direct';
    }

    public static function labelFromUtmSource(string $utmSource): string
    {
        $key = strtolower(trim($utmSource));
        foreach (self::$domainLabels as $domain => $label) {
            if (str_starts_with($domain, $key) || $key === str_replace('.com', '', $domain)) {
                return $label;
            }
        }
        return ucfirst($key);
    }

    public static function labelFromDomain(string $host): string
    {
        $host = strtolower($host);
        foreach (self::$domainLabels as $domain => $label) {
            if ($host === $domain || str_ends_with($host, '.' . $domain)) {
                return $label;
            }
        }
        return 'Other';
    }

    public static function extractHost(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }
        $parsed = parse_url($url);
        return isset($parsed['host']) ? $parsed['host'] : null;
    }
}
