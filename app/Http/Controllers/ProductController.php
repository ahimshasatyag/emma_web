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
            'title' => 'Produk & Kategori Mesin — PT. Eka Maju Mesinindo',
            'description' => 'Pilih kategori Mesin Grafika, Mesin Pengemasan, Mesin Karton Box, dan Mesin Plastik dari PT. Eka Maju Mesinindo.',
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

        $seo = [
            'title' => $machine['code'] . ' — ' . $machine['name'] . ' | PT. Eka Maju Mesinindo',
            'description' => $machine['shortDesc'],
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
