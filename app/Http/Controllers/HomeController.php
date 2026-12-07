<?php

namespace App\Http\Controllers;

use App\Services\MachineCatalogService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly MachineCatalogService $catalog,
    ) {}

    /**
     * Tampilkan halaman beranda PT. Eka Maju Mesinindo.
     */
    public function index(): View
    {
        $machines = $this->catalog->allMachines();
        $brands = $this->defaultBrands();
        $heroBanners = $this->defaultHeroBanners();
        $carouselSlides = $this->defaultCarouselSlides();

        $isEn = app()->getLocale() === 'en';
        $categories = [
            ['slug' => 'all', 'label' => ($isEn ? 'ALL' : 'SEMUA') . ' (' . count($machines) . ')', 'is_promo' => false],
            ['slug' => 'grafika', 'label' => $isEn ? 'GRAPHIC MACHINERY' : 'MESIN GRAFIKA', 'is_promo' => false],
            ['slug' => 'pengemas', 'label' => $isEn ? 'PACKAGING MACHINERY' : 'MESIN PENGEMAS', 'is_promo' => false],
            ['slug' => 'karton', 'label' => $isEn ? 'CARTON BOX' : 'DUS KARTON', 'is_promo' => false],
            ['slug' => 'plastik', 'label' => $isEn ? 'PLASTIC MACHINERY' : 'MESIN PLASTIK', 'is_promo' => false],
        ];

        $seo = [
            'title' => 'Eka Maju Mesinindo',
            'description' => __('site.default_description'),
        ];

        return view('pages.home.home', compact(
            'machines',
            'categories',
            'brands',
            'heroBanners',
            'carouselSlides',
            'seo',
        ));
    }

    /**
     * Daftar merek prinsipal global.
     *
     * @return array<int, string>
     */
    private function defaultBrands(): array
    {
        return [
            'TEDERIC',
            'YAN HING GROUP',
            'AUTOPRINT',
            'AEM MACHINERY',
            'ZH FOLDER GLUER',
            'JBZ PACKAGING',
        ];
    }

    /**
     * Daftar banner carousel utama pada Hero Section.
     *
     * @return array<int, array<string, string>>
     */
    private function defaultHeroBanners(): array
    {
        return [
            [
                'image' => 'images/carousel1 - Copy - Copy.png',
                'brand' => 'JASU',
                'title' => 'Single Stage Injection Stretch Blow Molding Machine',
                'category' => 'Mesin Plastik',
            ],
            [
                'image' => 'images/carousel2 - Copy - Copy.png',
                'brand' => 'Baumer hhs',
                'title' => 'Authorized Indonesia Local Partner — Gluing System',
                'category' => 'Dus Karton',
            ],
            [
                'image' => 'images/carousel4 - Copy.png',
                'brand' => 'GUOWEI',
                'title' => 'GUOWEI Cutting System — Professional Paper Cutter',
                'category' => 'Mesin Grafika',
            ],
            [
                'image' => 'images/carousel5 - Copy.png',
                'brand' => 'Guangming',
                'title' => 'GMB Laminators — Fully & Semi-Automatic Laminating',
                'category' => 'Mesin Grafika',
            ],
            [
                'image' => 'images/carousel7.png',
                'brand' => 'TOPSTAR',
                'title' => 'Centralized Feeding System — Plastic Automation Solutions',
                'category' => 'Mesin Plastik',
            ],
            [
                'image' => 'images/carousel8.png',
                'brand' => 'Dayuan',
                'title' => 'Hot Foil Stamping, Die Cutting & High Speed Cutting Machine',
                'category' => 'Mesin Grafika',
            ],
            [
                'image' => 'images/carousel9.png',
                'brand' => 'Yan Hing',
                'title' => 'DF Series & I-Mach Series — Plastics Injection Moulding',
                'category' => 'Mesin Plastik',
            ],
        ];
    }

    /**
     * Slide sorotan & promo untuk Showcase Carousel.
     *
     * @return array<int, array<string, mixed>>
     */
    private function defaultCarouselSlides(): array
    {
        return [
            [
                'indexLabel' => '01',
                'tag' => 'FLAGSHIP // MESIN GRAFIKA',
                'tabTitle' => 'AEM-1080Q Die-Cutting',
                'title' => 'AEM-1080Q Automatic Die Cutting With Waste Clearance',
                'subtitle' => 'Produksi kemasan karton lipat berkecepatan tinggi dengan pembersihan limbah terintegrasi dan akurasi gripper bar tingkat mikron.',
                'category' => 'grafika',
                'productId' => 'aem-1080q',
                'highlights' => [
                    ['label' => 'OPERASI', 'val' => 'Full Automatic'],
                    ['label' => 'FITUR', 'val' => 'Waste Clearance'],
                    ['label' => 'STANDAR', 'val' => 'ISO 9001:2015'],
                ],
                'secondaryAction' => ['label' => 'Filter Mesin Grafika', 'type' => 'filter', 'value' => 'grafika'],
            ],
            [
                'indexLabel' => '02',
                'tag' => 'ALL-ELECTRIC // MESIN PLASTIK',
                'tabTitle' => 'Tederic DE Series',
                'title' => 'Tederic DE Series All-Electric Injection Molding',
                'subtitle' => 'Berbasis platform Tederic DREAM dengan teknologi direct driving super responsif, hemat energi, dan ideal untuk standar ruang bersih.',
                'category' => 'plastik',
                'productId' => 'de-series',
                'highlights' => [
                    ['label' => 'PENGGERAK', 'val' => 'Direct Electric'],
                    ['label' => 'EFISIENSI', 'val' => 'Ultra-Low Power'],
                    ['label' => 'APLIKASI', 'val' => 'Medis & Presisi'],
                ],
                'secondaryAction' => ['label' => 'Filter Mesin Plastik', 'type' => 'filter', 'value' => 'plastik'],
            ],
            [
                'indexLabel' => '03',
                'tag' => 'ECO PACKAGING // MESIN PENGEMAS',
                'tabTitle' => 'JBZ-35S & FHJ-AT III',
                'title' => 'Lini Produksi Paper Bowl & Paper Lunch Box Otomatis',
                'subtitle' => 'Solusi lengkap kemasan F&B ramah lingkungan dengan rangka baja utuh, pelumasan oil-poured, dan kapasitas stabil 25–30 pcs/menit.',
                'category' => 'pengemas',
                'productId' => 'jbz-35s',
                'highlights' => [
                    ['label' => 'RANGKA', 'val' => 'Whole Steel Plate'],
                    ['label' => 'MOLDING', 'val' => 'Multi-Size Ready'],
                    ['label' => 'STOK', 'val' => 'Ready Showcase'],
                ],
                'secondaryAction' => ['label' => 'Filter Mesin Pengemas', 'type' => 'filter', 'value' => 'pengemas'],
            ],
            [
                'indexLabel' => '04',
                'tag' => 'PROMO TERBATAS // CUCI GUDANG',
                'tabTitle' => 'Obral & Rekondisi QC',
                'title' => 'Program Cuci Gudang & Unit Rekondisi Bersertifikasi',
                'subtitle' => 'Penawaran khusus untuk NC-2200 Thin Blade Slitter Scorer dan QZX-115 Paper Cutting yang telah lulus uji inspeksi teknisi di Gudang Kapuk.',
                'category' => 'karton',
                'productId' => 'promo-guillotine-115',
                'highlights' => [
                    ['label' => 'INSPEKSI', 'val' => 'Lulus QC Teknisi'],
                    ['label' => 'LOKASI', 'val' => 'Gudang Kapuk'],
                    ['label' => 'KATEGORI', 'val' => 'Harga Khusus'],
                ],
                'secondaryAction' => ['label' => 'Lihat Semua Promo', 'type' => 'filter', 'value' => 'promo'],
            ],
        ];
    }
}
