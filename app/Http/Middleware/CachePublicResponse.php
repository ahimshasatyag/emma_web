<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CachePublicResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        // Hanya cache respons GET/HEAD publik yang sukses (skip admin, livewire, locale switch, dan user login)
        if (
            ! in_array($request->getMethod(), ['GET', 'HEAD'], true)
            || $response->getStatusCode() !== 200
            || $request->is('admin*', 'livewire*', 'health', 'up', 'locale/*')
            || $request->user() !== null
        ) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if (! str_contains($contentType, 'text/html') && ! str_contains($contentType, 'application/xml')) {
            return $response;
        }

        $content = $response->getContent();
        if (is_string($content) && $content !== '') {
            $etag = '"' . md5(app()->getLocale() . '|' . $content) . '"';
            $response->setEtag($etag);
            $response->headers->set('Cache-Control', 'public, max-age=60, stale-while-revalidate=300');
            $response->headers->set('Vary', 'Accept-Encoding, Cookie');

            if ($response->isNotModified($request)) {
                return $response;
            }
        }

        return $response;
    }
}
