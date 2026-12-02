@props([
    'title' => 'PT. Eka Maju Mesinindo — Industrial Machinery',
    'description' => 'Sejak 1982, PT. Eka Maju Mesinindo menghadirkan distribusi mesin grafika, pengemasan, dus karton, dan plastik injeksi berstandar ISO 9001:2015.',
    'image' => null,
])

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}" />
<meta property="og:type" content="website" />
<meta property="og:title" content="{{ $title }}" />
<meta property="og:description" content="{{ $description }}" />
<meta property="og:url" content="{{ url()->current() }}" />
@if ($image)
    <meta property="og:image" content="{{ $image }}" />
@endif

