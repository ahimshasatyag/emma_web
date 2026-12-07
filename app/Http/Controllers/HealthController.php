<?php

namespace App\Http\Controllers;

use App\Services\MachineCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Throwable;

class HealthController extends Controller
{
    public function __invoke(MachineCatalogService $catalog): JsonResponse
    {
        $checks = [
            'cache' => false,
            'storage' => is_writable(storage_path('framework/cache')),
            'catalog' => false,
        ];

        try {
            $probeKey = 'ekamaju.health.probe';
            Cache::put($probeKey, 'ok', 10);
            $checks['cache'] = Cache::get($probeKey) === 'ok';
        } catch (Throwable) {
            $checks['cache'] = false;
        }

        try {
            $checks['catalog'] = count($catalog->searchIndex()) > 0;
        } catch (Throwable) {
            $checks['catalog'] = false;
        }

        $healthy = ! in_array(false, $checks, true);

        return response()->json([
            'status' => $healthy ? 'ok' : 'degraded',
            'app' => config('app.name', 'Eka Maju Mesinindo'),
            'environment' => app()->environment(),
            'timestamp' => now()->toIso8601String(),
            'checks' => $checks,
        ], $healthy ? 200 : 503, [
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }
}
