@php
    $seoBase = rtrim(config('seo.base_url'), '/');
    $items = [];
    foreach ($crumbs as $position => [$crumbName, $crumbPath]) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $position + 1,
            'name' => $crumbName,
            'item' => $seoBase . ($crumbPath === '/' ? '/' : $crumbPath),
        ];
    }
    $breadcrumbSchema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
@endphp
<script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
