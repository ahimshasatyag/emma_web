<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class ResolveViteAssets
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan URL aset menggunakan HTTPS saat diakses lewat tunnel (ngrok / cloudflared / devtunnels)
        if ($request->isSecure() || $request->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        $hotFile = public_path('hot');
        $manifestFile = public_path('build/manifest.json');

        if (is_file($hotFile) && is_file($manifestFile)) {
            $hotUrl = trim((string) @file_get_contents($hotFile));
            $hotHost = parse_url($hotUrl, PHP_URL_HOST);
            $hotIsLoopback = in_array($hotHost, ['localhost', '127.0.0.1', '::1', '[::1]'], true);

            $reqHost = $request->getHost();
            $clientIp = (string) $request->ip();

            $isLocalHost = in_array($reqHost, ['localhost', '127.0.0.1', '::1'], true)
                || str_ends_with($reqHost, '.test')
                || str_ends_with($reqHost, '.local');
            $isLocalClient = in_array($clientIp, ['127.0.0.1', '::1'], true);
            $isMobileUserAgent = (bool) preg_match('/iPhone|iPad|iPod|Android|Mobile/i', (string) $request->userAgent());
            $isEmbeddedFrame = $request->header('sec-fetch-dest') === 'iframe';

            if ($hotIsLoopback && (! $isLocalHost || ! $isLocalClient || $isMobileUserAgent || $isEmbeddedFrame)) {
                Vite::useHotFile(storage_path('framework/vite-remote-disabled.hot'));
            } else {
                Vite::useHotFile($hotFile);
            }
        }

        return $next($request);
    }
}

