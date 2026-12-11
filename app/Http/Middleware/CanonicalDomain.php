<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CanonicalDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());
        $noindexHosts = (array) config('seo.noindex_hosts', []);
        $canonicalDomain = rtrim((string) config('seo.canonical_domain', ''), '/');
        $shouldRedirect = (bool) config('seo.redirect_preview_to_canonical', false);

        $isPreviewHost = false;
        foreach ($noindexHosts as $suffix) {
            if ($suffix !== '' && str_ends_with($host, strtolower($suffix))) {
                $isPreviewHost = true;
                break;
            }
        }

        $canonicalHost = $canonicalDomain !== '' ? strtolower((string) parse_url($canonicalDomain, PHP_URL_HOST)) : '';
        $isDuplicatePreview = $isPreviewHost && $canonicalHost !== '' && $canonicalHost !== $host;

        // Redirect 301 permanen dari domain preview ke domain utama HANYA jika SEO_CANONICAL_DOMAIN sudah dikonfigurasi
        if ($isDuplicatePreview && $shouldRedirect) {
            $target = $canonicalDomain . $request->getRequestUri();

            return redirect()->away($target, 301);
        }

        /** @var Response $response */
        $response = $next($request);

        // Pasang X-Robots-Tag: noindex HANYA jika sudah ada domain utama berbeda (cegah memblokir indexing saat masih live di vercel.app)
        if ($isDuplicatePreview) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        // Pasang HTTP Link Canonical bersih (tanpa query string acak seperti ?utm_source=...)
        if (
            in_array($request->getMethod(), ['GET', 'HEAD'], true)
            && $response->getStatusCode() === 200
            && ! $request->is('admin*', 'livewire*', 'health', 'up', 'locale/*')
        ) {
            $cleanPath = '/' . ltrim($request->path(), '/');
            $canonicalBase = $canonicalDomain !== '' ? $canonicalDomain : $request->getSchemeAndHttpHost();
            $canonicalUrl = $cleanPath === '/' ? $canonicalBase . '/' : $canonicalBase . $cleanPath;
            $response->headers->set('Link', "<{$canonicalUrl}>; rel=\"canonical\"");
        }

        return $response;
    }
}
