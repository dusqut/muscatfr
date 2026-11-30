<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class StorefrontHomeData
{
    /**
     * Load structured homepage sections from JSON localized for EN or AR.
     *
     * @return array<string, mixed>
     */
    public static function forLocale(string $locale): array
    {
        $raw = json_decode(File::get(resource_path('data/storefront-home.json')), true);
        if (! is_array($raw)) {
            return [];
        }

        $pick = static fn (mixed $value): string => is_array($value)
            ? (string) ($value[$locale] ?? $value['en'] ?? '')
            : (string) ($value ?? '');

        $mapProducts = static function (array $items) use ($locale, $pick): array {
            return array_map(static function (array $item) use ($locale, $pick): array {
                return [
                    'id' => $item['id'],
                    'brand' => $item['brand'],
                    'name' => $pick($item['name']),
                    'volume' => $pick($item['volume']),
                    'price_omr' => $item['price_omr'],
                    'badge' => ! empty($item['badge']) ? $pick($item['badge']) : null,
                    'image' => $item['image'],
                    'ratio' => $item['ratio'] ?? '4:5',
                    'url' => route($item['route'], ['locale' => $locale, ...($item['params'] ?? [])]),
                ];
            }, $items);
        };

        return [
            'hero' => [
                'desktop_image' => $raw['hero']['desktop_image'],
                'desktop_ratio' => $raw['hero']['desktop_ratio'],
                'mobile_image' => $raw['hero']['mobile_image'],
                'mobile_ratio' => $raw['hero']['mobile_ratio'],
                'eyebrow' => $pick($raw['hero']['eyebrow']),
                'title' => $pick($raw['hero']['title']),
                'subtitle' => $pick($raw['hero']['subtitle']),
                'primary_cta' => [
                    'label' => $pick($raw['hero']['primary_cta']['label']),
                    'url' => $raw['hero']['primary_cta']['target'],
                ],
                'secondary_cta' => [
                    'label' => $pick($raw['hero']['secondary_cta']['label']),
                    'url' => route($raw['hero']['secondary_cta']['route'], ['locale' => $locale]),
                ],
            ],
            'core_categories' => array_map(static function (array $cat) use ($locale, $pick): array {
                return [
                    'key' => $cat['key'],
                    'label' => $pick($cat['label']),
                    'image' => $cat['image'],
                    'ratio' => $cat['ratio'] ?? '4:3',
                    'url' => route($cat['route'], ['locale' => $locale, ...($cat['params'] ?? [])]),
                ];
            }, $raw['core_categories'] ?? []),
            'bestsellers' => $mapProducts($raw['bestsellers'] ?? []),
            'audiences' => array_map(static function (array $aud) use ($locale, $pick): array {
                return [
                    'key' => $aud['key'],
                    'title' => $pick($aud['title']),
                    'subtitle' => $pick($aud['subtitle']),
                    'image' => $aud['image'],
                    'ratio' => $aud['ratio'] ?? '3:4',
                    'url' => route($aud['route'], ['locale' => $locale, ...($aud['params'] ?? [])]),
                ];
            }, $raw['audiences'] ?? []),
            'spotlight' => [
                'eyebrow' => $pick($raw['spotlight']['eyebrow']),
                'title' => $pick($raw['spotlight']['title']),
                'description' => $pick($raw['spotlight']['description']),
                'cta_label' => $pick($raw['spotlight']['cta_label']),
                'image' => $raw['spotlight']['image'],
                'ratio' => $raw['spotlight']['ratio'] ?? '16:10',
                'url' => route($raw['spotlight']['route'], ['locale' => $locale]),
                'products' => $mapProducts($raw['spotlight']['products'] ?? []),
            ],
            'scent_families' => array_map(static function (array $scent) use ($locale, $pick): array {
                return [
                    'key' => $scent['key'],
                    'title' => $pick($scent['title']),
                    'notes' => $pick($scent['notes']),
                    'image' => $scent['image'],
                    'ratio' => $scent['ratio'] ?? '1:1',
                    'url' => route($scent['route'], ['locale' => $locale, ...($scent['params'] ?? [])]),
                ];
            }, $raw['scent_families'] ?? []),
            'featured_brands' => array_map(static function (array $brand) use ($locale): array {
                return [
                    'name' => $brand['name'],
                    'image' => $brand['image'],
                    'url' => route($brand['route'], ['locale' => $locale]),
                ];
            }, $raw['featured_brands'] ?? []),
            'trust_badges' => array_map(static function (array $badge) use ($pick): array {
                return [
                    'icon' => $badge['icon'],
                    'title' => $pick($badge['title']),
                    'description' => $pick($badge['description']),
                ];
            }, $raw['trust_badges'] ?? []),
        ];
    }
}
