@php
    $seoBase = rtrim(config('seo.base_url'), '/');
    $graph = [[
        '@context' => 'https://schema.org',
        '@type' => 'LegalService',
        '@id' => $seoBase . '/#organization',
        'name' => 'Advokatska kancelarija Gotovac & Saradnici',
        'alternateName' => 'Gotovac i Saradnici',
        'url' => $seoBase . '/',
        'logo' => $seoBase . '/img/logo/new-full-logo.png',
        'image' => $seoBase . '/img/social-media-image.jpg',
        'description' => 'Advokatska kancelarija iz Beograda osnovana 1996. godine. Naknada štete iz saobraćajnih nezgoda i povreda na radu, naplata potraživanja, privredno, obligaciono, krivično i porodično pravo.',
        'foundingDate' => '1996',
        'telephone' => '+38163417117',
        'email' => 'advgotovac@gmail.com',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Španskih boraca 24v',
            'addressLocality' => 'Beograd',
            'addressCountry' => 'RS',
        ],
        'openingHoursSpecification' => [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'opens' => '10:00',
            'closes' => '17:00',
        ]],
        'areaServed' => [
            ['@type' => 'Country', 'name' => 'Srbija'],
            ['@type' => 'Country', 'name' => 'Bosna i Hercegovina'],
        ],
        'department' => [[
            '@type' => 'LegalService',
            'name' => 'Advokatska kancelarija Gotovac & Saradnici - Zvornik',
            'telephone' => '+38756210752',
            'email' => 'jovangotovac@gmail.com',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Svetog Save 56',
                'addressLocality' => 'Zvornik',
                'addressCountry' => 'BA',
            ],
        ]],
    ]];
    if (!empty($withWebsite)) {
        $graph[] = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $seoBase . '/#website',
            'url' => $seoBase . '/',
            'name' => 'Advokatska kancelarija Gotovac & Saradnici',
            'inLanguage' => 'sr',
            'publisher' => ['@id' => $seoBase . '/#organization'],
        ];
    }
@endphp
@foreach($graph as $node)
<script type="application/ld+json">{!! json_encode($node, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endforeach
