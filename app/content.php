<?php
declare(strict_types=1);

function arbnt_content(string $collection): array {
    if (!in_array($collection, ['sections', 'articles'], true)) {
        throw new InvalidArgumentException('Unknown content collection');
    }
    $file = dirname(__DIR__) . '/content/' . $collection . '.json';
    if (!is_file($file)) return [];
    $data = json_decode((string) file_get_contents($file), true);
    return is_array($data) ? $data : [];
}

function arbnt_published(string $collection): array {
    return array_values(array_filter(
        arbnt_content($collection),
        static fn(array $item): bool => ($item['status'] ?? '') === 'published'
    ));
}

function arbnt_by_slug(string $collection, string $slug): ?array {
    foreach (arbnt_published($collection) as $item) {
        if (($item['slug'] ?? '') === $slug) return $item;
    }
    return null;
}

function arbnt_locale_value(array $item, string $field, string $locale = 'ar'): string {
    $suffix = $locale === 'en' ? '_en' : '_ar';
    return (string) ($item[$field . $suffix] ?? $item[$field . '_ar'] ?? '');
}
