<?php
declare(strict_types=1);

function arbnt_seo(array $data): array {
    $site = (string) ($data['site_name'] ?? 'عرب نت | ARBNT');
    $title = trim((string) ($data['title'] ?? $site));
    $description = trim((string) ($data['description'] ?? 'الشبكة العربية للمعرفة والتقنية والمجتمعات.'));
    $url = trim((string) ($data['url'] ?? 'https://arabnt.com/'));
    return [
        'title' => $title,
        'description' => $description,
        'canonical' => $url,
        'og:title' => $title,
        'og:description' => $description,
        'og:url' => $url,
        'robots' => ($data['indexable'] ?? true) ? 'index,follow,max-image-preview:large' : 'noindex,nofollow',
        'type' => (string) ($data['type'] ?? 'website')
    ];
}

function arbnt_jsonld(array $data): string {
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}
