<?php

namespace App\Http\Controllers;

use App\Services\MachineCatalogService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private readonly MachineCatalogService $catalog,
    ) {}

    /**
     * Tampilkan halaman utama Kategori Produk (4 Card Kategori Utama).
     */
    public function index(): View
    {
        $categoryGroups = $this->catalog->categoryGroupsWithCounts();

        $seo = [
            'title' => __('pages.product.title') . ' — PT. Eka Maju Mesinindo',
            'description' => __('pages.product.subtitle'),
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home')],
                ['name' => __('pages.product.title'), 'url' => route('product')],
            ],
        ];

        return view('pages.product.product', compact(
            'categoryGroups',
            'seo',
        ));
    }

    /**
     * Tampilkan halaman List Mesin berdasarkan kategori card yang dipilih.
     */
    public function category(Request $request, string $category): View
    {
        $categoryGroups = $this->catalog->categoryGroups();
        $currentCategory = $this->catalog->findCategory($category);

        if (! $currentCategory) {
            abort(404);
        }

        $machines = $this->catalog->machinesByCategory($category);
        $activeSub = (string) $request->query('sub', 'all');

        $seo = [
            'title' => $currentCategory['name'] . ' — PT. Eka Maju Mesinindo',
            'description' => $currentCategory['description'],
            'image' => asset($currentCategory['image']),
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home')],
                ['name' => __('pages.product.title'), 'url' => route('product')],
                ['name' => $currentCategory['name'], 'url' => route('product.category', $currentCategory['slug'])],
            ],
        ];

        return view('pages.product.category', compact(
            'currentCategory',
            'categoryGroups',
            'machines',
            'activeSub',
            'seo',
        ));
    }

    /**
     * Tampilkan halaman Detail Mesin.
     */
    public function show(string $category, string $slug): View
    {
        $currentCategory = $this->catalog->findCategory($category);

        if (! $currentCategory) {
            abort(404);
        }

        $machine = $this->catalog->findMachine($category, $slug);

        if (! $machine) {
            abort(404);
        }

        $relatedMachines = $this->catalog->relatedMachines($category, $slug, 3);
        $machines = array_merge([$machine], $relatedMachines);

        $detailUrl = route('product.detail', [$currentCategory['slug'], $machine['slug']]);
        $productImage = ! empty($machine['image']) ? asset($machine['image']) : asset('images/logo_icon.png');

        $seo = [
            'title' => $machine['code'] . ' — ' . $machine['name'] . ' | PT. Eka Maju Mesinindo',
            'description' => $machine['shortDesc'],
            'image' => $productImage,
            'type' => 'product',
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home')],
                ['name' => __('pages.product.title'), 'url' => route('product')],
                ['name' => $currentCategory['name'], 'url' => route('product.category', $currentCategory['slug'])],
                ['name' => $machine['code'], 'url' => $detailUrl],
            ],
            'schema' => [
                '@type' => 'Product',
                'name' => $machine['name'] . ' (' . $machine['code'] . ')',
                'sku' => $machine['code'],
                'mpn' => $machine['code'],
                'description' => $machine['description'] ?? $machine['shortDesc'],
                'image' => $productImage,
                'category' => $currentCategory['name'],
                'url' => $detailUrl,
                'brand' => [
                    '@type' => 'Brand',
                    'name' => $machine['brand'] ?: 'PT. Eka Maju Mesinindo',
                ],
                'offers' => [
                    '@type' => 'Offer',
                    'url' => $detailUrl,
                    'availability' => 'https://schema.org/InStock',
                    'seller' => [
                        '@type' => 'Organization',
                        'name' => 'PT. Eka Maju Mesinindo',
                    ],
                ],
            ],
        ];

        return view('pages.product.detail', compact(
            'currentCategory',
            'machine',
            'relatedMachines',
            'machines',
            'seo',
        ));
    }
}
