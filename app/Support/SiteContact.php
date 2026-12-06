<?php

namespace App\Support;

use App\Helpers\Settings;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SiteContact
{
    public static function emails(): Collection
    {
        return collect(rescue(fn () => Settings::emails(), [], report: false))
            ->map(fn ($email) => trim((string) $email))
            ->filter(fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values();
    }

    public static function phones(): Collection
    {
        return collect(rescue(fn () => Settings::phones(), [], report: false))
            ->map(fn ($phone) => trim((string) $phone))
            ->filter()
            ->unique()
            ->map(fn ($phone) => ['label' => $phone, 'href' => 'tel:'.preg_replace('/[^0-9+]/', '', $phone)])
            ->values();
    }

    public static function addresses(): Collection
    {
        return collect(rescue(fn () => Settings::addresses(), [], report: false))
            ->map(function ($address) {
                $text = trim((string) (is_array($address) ? ($address['text'] ?? '') : $address));

                if ($text === '') {
                    return null;
                }

                return [
                    'label' => is_array($address) ? trim((string) ($address['label'] ?? '')) : '',
                    'text' => $text,
                    'map' => self::mapSource(is_array($address) ? ($address['map_iframe'] ?? null) : null),
                    'directions' => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode(preg_replace('/\s+/', ' ', $text)),
                ];
            })
            ->filter()
            ->values();
    }

    public static function socials(): Collection
    {
        return collect(rescue(fn () => Settings::socialLinks(), [], report: false))
            ->map(function ($social) {
                $url = is_array($social) ? trim((string) ($social['url'] ?? '')) : '';

                if (! Str::startsWith($url, ['https://', 'http://'])) {
                    return null;
                }

                $platform = trim((string) ($social['platform'] ?? $social['label'] ?? ''));
                $icon = self::iconFor($platform);
                if ($icon === 'link') {
                    $icon = self::iconFor((string) parse_url($url, PHP_URL_HOST));
                }

                return [
                    'label' => $platform !== '' ? $platform : Str::headline($icon === 'link' ? 'Website' : $icon),
                    'url' => $url,
                    'icon' => $icon,
                ];
            })
            ->filter()
            ->values();
    }

    public static function hasDetails(): bool
    {
        return self::emails()->isNotEmpty() || self::phones()->isNotEmpty() || self::addresses()->isNotEmpty();
    }

    private static function iconFor(string $hint): string
    {
        $hint = Str::lower($hint);

        foreach ([
            'linkedin' => 'linkedin',
            'facebook' => 'facebook',
            'fb.com' => 'facebook',
            'instagram' => 'instagram',
            'twitter' => 'x',
            'x.com' => 'x',
            'youtube' => 'youtube',
            'youtu.be' => 'youtube',
            'tiktok' => 'tiktok',
            'pinterest' => 'pinterest',
            'whatsapp' => 'whatsapp',
            'wa.me' => 'whatsapp',
            'github' => 'github',
        ] as $needle => $icon) {
            if (Str::contains($hint, $needle)) {
                return $icon;
            }
        }

        return preg_match('/(^|\s)x(\s|$)/', $hint) ? 'x' : 'link';
    }

    private static function mapSource(?string $iframe): ?string
    {
        if (blank($iframe)) {
            return null;
        }

        $src = preg_match('/src\s*=\s*["\']([^"\']+)["\']/i', $iframe, $m) ? html_entity_decode($m[1]) : trim($iframe);
        $host = Str::lower((string) parse_url($src, PHP_URL_HOST));

        return Str::startsWith($src, 'https://') && Str::contains($host, ['google.', 'openstreetmap.org', 'bing.com']) ? $src : null;
    }
}
