@props([
    'title' => 'Eka Maju Mesinindo',
    'description' => 'PT. Eka Maju Mesinindo menghadirkan distribusi mesin grafika, pengemasan, dus karton, dan plastik injeksi berstandar ISO 9001:2015.',
    'image' => null,
    'type' => 'website',
    'robots' => 'index, follow, max-image-preview:large',
    'canonical' => null,
    'breadcrumbs' => [],
    'schema' => null,
])

@php
    $canonicalDomain = rtrim((string) config('seo.canonical_domain', ''), '/');
    $cleanPath = '/' . ltrim(request()->path(), '/');
    $defaultCanonical = $canonicalDomain !== ''
        ? ($cleanPath === '/' ? $canonicalDomain . '/' : $canonicalDomain . $cleanPath)
        : url()->current();
    $canonicalUrl = $canonical ?: $defaultCanonical;

    $ogImage = $image ?: asset('images/logo_icon.png');
    $isEnglish = app()->getLocale() === 'en';
    $gscToken = trim((string) config('seo.google_site_verification', ''));
    $siteBase = $canonicalDomain !== '' ? $canonicalDomain : rtrim(url('/'), '/');

    $graph = [
        [
            '@type' => 'Organization',
            '@id' => $siteBase . '/#organization',
            'name' => 'PT. Eka Maju Mesinindo',
            'url' => $siteBase . '/',
            'logo' => asset('images/logo_icon.png'),
            'foundingDate' => '1982',
            'email' => 'sales-emm@ekamaju.co.id',
            'telephone' => '+62-21-6602665',
            'description' => $description,
            'sameAs' => [
                'https://www.facebook.com/ekamaju.id',
                'https://www.instagram.com/ekamaju.mesinindo',
                'https://www.youtube.com/user/ekamaju',
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+62-21-6602665',
                    'contactType' => 'sales',
                    'email' => 'sales-emm@ekamaju.co.id',
                    'areaServed' => 'ID',
                    'availableLanguage' => ['Indonesian', 'English'],
                ],
            ],
        ],
        [
            '@type' => 'LocalBusiness',
            '@id' => $siteBase . '/#head-office',
            'name' => 'PT. Eka Maju Mesinindo — Kantor Pusat Jakarta',
            'image' => asset('images/logo-eka.png'),
            'url' => $siteBase . '/',
            'telephone' => '+62-21-6602665',
            'email' => 'sales-emm@ekamaju.co.id',
            'openingHours' => 'Mo-Fr 08:30-17:00',
            'parentOrganization' => ['@id' => $siteBase . '/#organization'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Terusan Bandengan Utara No.16 / B 3-4',
                'addressLocality' => 'Jakarta Utara',
                'addressRegion' => 'DKI Jakarta',
                'postalCode' => '14450',
                'addressCountry' => 'ID',
            ],
        ],
        [
            '@type' => 'LocalBusiness',
            '@id' => $siteBase . '/#east-java-branch',
            'name' => 'PT. Eka Maju Mesinindo — Cabang Jawa Timur',
            'image' => asset('images/company1.png'),
            'url' => $siteBase . '/contact',
            'telephone' => '+62-21-6602665',
            'openingHours' => 'Mo-Fr 08:30-17:00',
            'parentOrganization' => ['@id' => $siteBase . '/#organization'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Pergudangan SIRIE Nomor F8, Jl. Raya Lingkar Timur KM 5.5, Rangkah Kidul',
                'addressLocality' => 'Sidoarjo',
                'addressRegion' => 'Jawa Timur',
                'postalCode' => '61234',
                'addressCountry' => 'ID',
            ],
        ],
    ];

    if (! empty($breadcrumbs) && is_array($breadcrumbs)) {
        $itemList = [];
        foreach (array_values($breadcrumbs) as $idx => $crumb) {
            if (empty($crumb['name']) || empty($crumb['url'])) {
                continue;
            }
            $itemList[] = [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'],
            ];
        }
        if ($itemList !== []) {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => $itemList,
            ];
        }
    }

    if (is_array($schema) && ! empty($schema['@type'])) {
        $graph[] = $schema;
    }

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}" />
<meta name="robots" content="{{ $robots }}" />
<meta name="theme-color" content="#9e0b0f" media="(prefers-color-scheme: light)" />
<meta name="theme-color" content="#110b0c" media="(prefers-color-scheme: dark)" />
@if ($gscToken !== '')
    <meta name="google-site-verification" content="{{ $gscToken }}" />
@endif
<link rel="canonical" href="{{ $canonicalUrl }}" />

<link rel="icon" type="image/png" href="{{ asset('images/logo_icon.png') }}" />
<link rel="shortcut icon" type="image/png" href="{{ asset('images/logo_icon.png') }}" />
<link rel="apple-touch-icon" href="{{ asset('images/logo_icon.png') }}" />

<!-- Open Graph / Social Sharing -->
<meta property="og:site_name" content="PT. Eka Maju Mesinindo" />
<meta property="og:locale" content="{{ $isEnglish ? 'en_US' : 'id_ID' }}" />
<meta property="og:locale:alternate" content="{{ $isEnglish ? 'id_ID' : 'en_US' }}" />
<meta property="og:type" content="{{ $type }}" />
<meta property="og:title" content="{{ $title }}" />
<meta property="og:description" content="{{ $description }}" />
<meta property="og:url" content="{{ $canonicalUrl }}" />
<meta property="og:image" content="{{ $ogImage }}" />
<meta property="og:image:alt" content="{{ $title }}" />

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $title }}" />
<meta name="twitter:description" content="{{ $description }}" />
<meta name="twitter:image" content="{{ $ogImage }}" />

<!-- JSON-LD Structured Data (Organization, LocalBusiness, BreadcrumbList, Product/Article) -->
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
