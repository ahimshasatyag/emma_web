@props([
    'title' => 'Eka Maju Mesinindo',
    'description' => 'PT. Eka Maju Mesinindo menghadirkan distribusi mesin grafika, pengemasan, dus karton, dan plastik injeksi berstandar ISO 9001:2015.',
    'image' => null,
    'type' => 'website',
    'robots' => 'index, follow, max-image-preview:large',
    'canonical' => null,
])

@php
    $canonicalUrl = $canonical ?: url()->current();
    $ogImage = $image ?: asset('images/logo_icon.png');
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'PT. Eka Maju Mesinindo',
        'url' => url('/'),
        'logo' => asset('images/logo_icon.png'),
        'foundingDate' => '1982',
        'description' => $description,
        'sameAs' => [
            'https://www.facebook.com/ekamaju.id',
            'https://www.instagram.com/ekamaju.mesinindo',
            'https://www.youtube.com/user/ekamaju',
        ],
    ];
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}" />
<meta name="robots" content="{{ $robots }}" />
<meta name="theme-color" content="#9e0b0f" media="(prefers-color-scheme: light)" />
<meta name="theme-color" content="#110b0c" media="(prefers-color-scheme: dark)" />
<link rel="canonical" href="{{ $canonicalUrl }}" />

<link rel="icon" type="image/png" href="{{ asset('images/logo_icon.png') }}" />
<link rel="shortcut icon" type="image/png" href="{{ asset('images/logo_icon.png') }}" />
<link rel="apple-touch-icon" href="{{ asset('images/logo_icon.png') }}" />

<!-- Open Graph / Social Sharing -->
@php
    $isEnglish = app()->getLocale() === 'en';
@endphp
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

<!-- JSON-LD Organization Structured Data -->
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
