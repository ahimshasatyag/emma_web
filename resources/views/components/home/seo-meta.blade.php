@props([
    'title' => 'Eka Maju Mesinindo',
    'description' => 'PT. Eka Maju Mesinindo menghadirkan distribusi mesin grafika, pengemasan, dus karton, dan plastik injeksi berstandar ISO 9001:2015.',
    'image' => null,
])

<title>Eka Maju Mesinindo</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo_icon.png') }}" />
<link rel="shortcut icon" type="image/png" href="{{ asset('images/logo_icon.png') }}" />
<link rel="apple-touch-icon" href="{{ asset('images/logo_icon.png') }}" />
<meta name="description" content="{{ $description }}" />
<meta property="og:type" content="website" />
<meta property="og:title" content="{{ $title }}" />
<meta property="og:description" content="{{ $description }}" />
<meta property="og:url" content="{{ url()->current() }}" />
@if ($image)
    <meta property="og:image" content="{{ $image }}" />
@endif

