<?php

namespace App\Http\Controllers;

use App\Services\MachineCatalogService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(MachineCatalogService $catalog, MediaController $media): Response
    {
        $xml = Cache::remember('ekamaju.sitemap.xml.v2', 3600, function () use ($catalog, $media): string {
            $lastmod = now()->toDateString();

            $urls = [
                ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
                ['loc' => route('company.profile'), 'priority' => '0.8', 'changefreq' => 'monthly'],
                ['loc' => route('product'), 'priority' => '0.9', 'changefreq' => 'weekly'],
                ['loc' => route('media'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['loc' => route('media.all'), 'priority' => '0.7', 'changefreq' => 'weekly'],
                ['loc' => route('contact'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ];

            foreach ($catalog->categoryGroups() as $group) {
                $urls[] = [
                    'loc' => route('product.category', ['category' => $group['slug']]),
                    'priority' => '0.85',
                    'changefreq' => 'weekly',
                ];
            }

            foreach ($catalog->searchIndex() as $machine) {
                $urls[] = [
                    'loc' => $machine['url'],
                    'priority' => '0.75',
                    'changefreq' => 'monthly',
                ];
            }

            foreach ($media->articleSlugs() as $slug) {
                $urls[] = [
                    'loc' => route('media.show', ['slug' => $slug]),
                    'priority' => '0.7',
                    'changefreq' => 'monthly',
                ];
            }

            $lines = [
                '<?xml version="1.0" encoding="UTF-8"?>',
                '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
            ];

            foreach ($urls as $item) {
                $loc = htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $lines[] = '  <url>';
                $lines[] = "    <loc>{$loc}</loc>";
                $lines[] = "    <lastmod>{$lastmod}</lastmod>";
                $lines[] = "    <changefreq>{$item['changefreq']}</changefreq>";
                $lines[] = "    <priority>{$item['priority']}</priority>";
                $lines[] = '  </url>';
            }

            $lines[] = '</urlset>';

            return implode("\n", $lines);
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
