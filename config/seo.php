<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Canonical Primary Domain (Cegah Duplikat Domain seperti *.vercel.app)
    |--------------------------------------------------------------------------
    | Isi dengan URL domain resmi saat production, misal: https://ekamaju.co.id
    | Biarkan kosong saat development lokal.
    */
    'canonical_domain' => env('SEO_CANONICAL_DOMAIN', ''),

    /*
    |--------------------------------------------------------------------------
    | Preview / Staging Hosts yang Harus Dilindungi dari Index Google
    |--------------------------------------------------------------------------
    */
    'noindex_hosts' => [
        '.vercel.app',
        '.netlify.app',
        '.pages.dev',
        '.railway.app',
    ],

    /*
    |--------------------------------------------------------------------------
    | Redirect Permanen 301 dari Preview Host ke Canonical Domain
    |--------------------------------------------------------------------------
    | false = kirim header X-Robots-Tag: noindex, nofollow
    | true  = redirect 301 permanen ke canonical_domain
    */
    'redirect_preview_to_canonical' => (bool) env('SEO_REDIRECT_PREVIEW', false),

    /*
    |--------------------------------------------------------------------------
    | Google Search Console Verification Token
    |--------------------------------------------------------------------------
    | Isi dengan nilai content="..." dari Google Search Console HTML tag.
    */
    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION', ''),
];
