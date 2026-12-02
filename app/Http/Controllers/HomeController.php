<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman beranda PT. Eka Maju Mesinindo.
     */
    public function index(): View
    {
        $machines = $this->defaultMachines();
        $brands = $this->defaultBrands();
        $heroBanners = $this->defaultHeroBanners();
        $carouselSlides = $this->defaultCarouselSlides();

        $categories = [
            ['slug' => 'all', 'label' => 'SEMUA (' . count($machines) . ')', 'is_promo' => false],
            ['slug' => 'grafika', 'label' => 'MESIN GRAFIKA', 'is_promo' => false],
            ['slug' => 'pengemas', 'label' => 'MESIN PENGEMAS', 'is_promo' => false],
            ['slug' => 'karton', 'label' => 'DUS KARTON', 'is_promo' => false],
            ['slug' => 'plastik', 'label' => 'MESIN PLASTIK', 'is_promo' => false],
        ];

        $seo = [
            'title' => 'PT. Eka Maju Mesinindo — Distribusi Mesin Industri Grafika, Pengemas & Plastik',
            'description' => 'Sejak 1982, PT. Eka Maju Mesinindo menghadirkan mesin grafika, pengemasan, dus karton, dan plastik injeksi berstandar ISO 9001:2015 dengan dukungan purna jual nasional.',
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
     * Katalog mesin awal (siap diganti query Eloquent Machine::with(...) saat migrasi selesai).
     *
     * @return array<int, array<string, mixed>>
     */
    private function defaultMachines(): array
    {
        return [
            [
                'id' => 'aem-1080q',
                'code' => 'AEM-1080Q',
                'name' => 'Automatic Die Cutting With Waste Clearance',
                'category' => 'grafika',
                'categoryLabel' => 'Mesin Grafika',
                'brand' => 'AOER / AEM',
                'image' => 'images/product/mesin1.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin pond otomatis berkecepatan tinggi dengan unit pembersihan limbah (stripping) terintegrasi untuk kemasan karton lipat presisi.',
                'specs' => [
                    'Ukuran Kertas Maks.' => '1080 × 780 mm',
                    'Kecepatan Maks.' => '7.500 lembar/jam',
                    'Tekanan Pond' => '300 Ton',
                    'Sistem Kontrol' => 'PLC + Gripper Bar Presisi',
                    'Daya Listrik' => '22 kW (3 Phase)',
                ],
            ],
            [
                'id' => 'autoprint-fine-coat',
                'code' => 'FINE COAT 80',
                'name' => 'Autoprint Fine Coat 80 UV & Aqueous Coater',
                'category' => 'grafika',
                'categoryLabel' => 'Mesin Grafika',
                'brand' => 'AUTOPRINT',
                'image' => 'images/product/mesin6.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin pelapis UV dan aqueous berkecepatan tinggi untuk hasil finishing cetak mengkilap maupun doff yang seragam.',
                'specs' => [
                    'Lebar Kertas Maks.' => '800 × 1060 mm',
                    'Gramatur Kertas' => '130 – 500 gsm',
                    'Kecepatan Produksi' => '4.500 lembar/jam',
                    'Sistem Pengering' => 'UV Lamp + IR Conveyor',
                    'Aplikasi' => 'Kemasan & Commercial Print',
                ],
            ],
            [
                'id' => 'qzx-920',
                'code' => 'QZX-920',
                'name' => 'Program Controlled Hydraulic Paper Cutting',
                'category' => 'grafika',
                'categoryLabel' => 'Mesin Grafika',
                'brand' => 'EMM GRAFIKA',
                'image' => 'images/product/mesin2.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin potong kertas hidrolik dengan kontrol program digital layar sentuh, sensor keselamatan inframerah, dan meja berlapis krom.',
                'specs' => [
                    'Lebar Potong Maks.' => '920 mm',
                    'Tinggi Tumpukan' => '130 mm',
                    'Akurasi Positioning' => '±0.01 mm',
                    'Sistem Keamanan' => 'IR Light Curtain CE',
                    'Meja Kerja' => 'Chrome Plated + Air Cushion',
                ],
            ],
            [
                'id' => 'fm-1080',
                'code' => 'FM-1080',
                'name' => 'Automatic Thermal Film Laminating Machine',
                'category' => 'grafika',
                'categoryLabel' => 'Mesin Grafika',
                'brand' => 'JIALITE',
                'image' => 'images/product/mesin5.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin laminasi film termal otomatis penuh dengan sistem pemanas oli elektromagnetik yang stabil dan pemotong lembaran otomatis.',
                'specs' => [
                    'Ukuran Lembar Maks.' => '1080 × 1040 mm',
                    'Kecepatan Laminasi' => '0 – 60 m/menit',
                    'Sistem Pemanas' => 'Electromagnetic Oil Heating',
                    'Feeder' => 'High-Speed Vacuum Feeder',
                    'Kompatibilitas Film' => 'BOPP / PET / Thermal',
                ],
            ],
            [
                'id' => 'jbz-35s',
                'code' => 'JBZ-35S',
                'name' => 'Automatic Paper Bowl Forming Machine',
                'category' => 'pengemas',
                'categoryLabel' => 'Mesin Pengemas',
                'brand' => 'SINI / JBZ',
                'image' => 'images/product/mesin3.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin pembentuk mangkuk kertas otomatis rangka pelat baja utuh dengan pelumasan oil-poured untuk produksi kemasan F&B higienis.',
                'specs' => [
                    'Kapasitas Mangkuk' => '12 – 45 oz (Multi-Mold)',
                    'Kecepatan Produksi' => '45 – 55 pcs/menit',
                    'Konstruksi Rangka' => 'Whole Steel Plate Frame',
                    'Material Kertas' => 'Single / Double PE Coated',
                    'Sistem Pelumasan' => 'Automatic Oil-Poured',
                ],
            ],
            [
                'id' => 'fhj-at-iii',
                'code' => 'FHJ-AT III',
                'name' => 'Automatic Paper Bag & Lunch Box Forming Machine',
                'category' => 'pengemas',
                'categoryLabel' => 'Mesin Pengemas',
                'brand' => 'EMM PACKAGING',
                'image' => 'images/product/mesin8.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin pembentuk kantong kertas dan kotak makan kertas otomatis ramah lingkungan dengan pergantian cetakan cepat dan akurat.',
                'specs' => [
                    'Kecepatan Produksi' => '25 – 35 pcs/menit',
                    'Gramatur Kertas' => '200 – 450 gsm PE Coated',
                    'Sistem Pengumpan' => 'Vacuum Suction Auto Feeder',
                    'Kontrol Suhu' => 'Dual-Zone PID Heater',
                    'Daya Listrik' => '6.5 kW (3 Phase)',
                ],
            ],
            [
                'id' => 'jbz-12h',
                'code' => 'JBZ-12H',
                'name' => 'High-Speed Paper Cup Forming Machine',
                'category' => 'pengemas',
                'categoryLabel' => 'Mesin Pengemas',
                'brand' => 'SINI / JBZ',
                'image' => 'images/product/mesin3.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin pembuat gelas kertas berkecepatan tinggi dengan ultrasonic side sealing dan deteksi optik otomatis untuk kualitas konsisten.',
                'specs' => [
                    'Ukuran Gelas' => '3 – 16 oz',
                    'Kecepatan Produksi' => '80 – 100 pcs/menit',
                    'Side Sealing' => 'Ultrasonic Welding',
                    'Bottom Knurling' => 'Dual Station Rotary',
                    'Sistem Inspeksi' => 'Optical Fault Sensor',
                ],
            ],
            [
                'id' => 'de-series',
                'code' => 'DE SERIES',
                'name' => 'Tederic DE Series All-Electric Injection Molding',
                'category' => 'plastik',
                'categoryLabel' => 'Mesin Plastik',
                'brand' => 'TEDERIC',
                'image' => 'images/product/mesin7.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin cetak injeksi full-elektrik berbasis platform Tederic DREAM dengan teknologi direct driving super responsif dan hemat daya.',
                'specs' => [
                    'Clamping Force' => '600 – 6.500 kN',
                    'Sistem Penggerak' => 'Full All-Electric Direct Drive',
                    'Penghematan Energi' => 'Hingga 50% vs Hidrolik',
                    'Repeatability Berat' => '≤ 0.1%',
                    'Aplikasi' => 'Medis, Optik, Presisi Tinggi',
                ],
            ],
            [
                'id' => 'dh-series',
                'code' => 'DH SERIES',
                'name' => 'Tederic DH Series Servo-Hydraulic Injection Molding',
                'category' => 'plastik',
                'categoryLabel' => 'Mesin Plastik',
                'brand' => 'TEDERIC',
                'image' => 'images/product/mesin7.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin injeksi plastik servo-hidrolik serbaguna berkinerja tinggi untuk komponen otomotif, rumah tangga, dan kemasan berdinding tipis.',
                'specs' => [
                    'Clamping Force' => '900 – 12.000 kN',
                    'Sistem Hidrolik' => 'Closed-Loop Servo Pump',
                    'Struktur Platen' => 'High-Rigidity Box Platen',
                    'Kontroler' => 'KEBA High-Response CNC',
                    'Dukungan' => 'Instalasi & Training EMM',
                ],
            ],
            [
                'id' => 'yan-hing-sp-x',
                'code' => 'DF / SP-X SERIES',
                'name' => 'Yan Hing High-Precision Injection & Blow Molding',
                'category' => 'plastik',
                'categoryLabel' => 'Mesin Plastik',
                'brand' => 'YAN HING GROUP',
                'image' => 'images/product/mesin7.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin injeksi & extrusion blow molding presisi tinggi untuk produksi botol HDPE, jerrycan industri, hingga wadah farmasi dan pelumas.',
                'specs' => [
                    'Volume Wadah' => '50 ml – 20 Liter',
                    'Material' => 'HDPE / PP / PVC / LDPE',
                    'Kontrol Parison' => '100-Point Moog Parison',
                    'Sistem Clamping' => 'Tie-Barless Direct Linear',
                    'Stasiun' => 'Single / Double Station',
                ],
            ],
            [
                'id' => 'zh-880pfth',
                'code' => 'ZH-880PFTH',
                'name' => 'HOSON Automatic Crash-Lock Folder Gluer Machine',
                'category' => 'karton',
                'categoryLabel' => 'Dus Karton',
                'brand' => 'HOSON',
                'image' => 'images/product/mesin4.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin lipat dan lem dus karton otomatis untuk straight-line, crash-lock bottom, serta 4 & 6 corner box dengan akurasi registrasi tinggi.',
                'specs' => [
                    'Lebar Blank Maks.' => '880 mm',
                    'Kecepatan Sabuk' => '300 m/menit',
                    'Tipe Dus' => 'Straight, Lock-Bottom, 4/6 Corner',
                    'Sistem Lem' => 'Lower Disc + Cold Glue Spray',
                    'Penyetelan' => 'Motorized Carrier Memory',
                ],
            ],
            [
                'id' => 'ym-1450',
                'code' => 'YM-1450',
                'name' => 'Automatic High-Speed Flute Laminator',
                'category' => 'karton',
                'categoryLabel' => 'Dus Karton',
                'brand' => 'JIALITE',
                'image' => 'images/product/mesin5.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin laminasi kertas top sheet ke karton gelombang (corrugated flute) otomatis penuh dengan sensor servo tanpa benturan.',
                'specs' => [
                    'Ukuran Maksimal' => '1450 × 1450 mm',
                    'Kompatibilitas Flute' => 'A, B, C, E, F & 5-Ply Board',
                    'Kecepatan Maks.' => '12.000 lembar/jam',
                    'Registrasi' => 'Front Lay Servo Alignment',
                    'Sistem Lem' => 'Auto Circulation Glue Tank',
                ],
            ],
            [
                'id' => 'km-2200',
                'code' => 'KM-2200',
                'name' => 'Flexo Printer Slotter Die-Cutter Line',
                'category' => 'karton',
                'categoryLabel' => 'Dus Karton',
                'brand' => 'EMM KARTON',
                'image' => 'images/product/mesin2.png',
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Lini cetak flexo, slotting, dan rotary die-cutting otomatis untuk produksi karton box gelombang skala pabrik besar.',
                'specs' => [
                    'Ukuran Lembar Maks.' => '1200 × 2200 mm',
                    'Unit Warna' => '2 – 4 Warna Flexo',
                    'Sistem Feeder' => 'Lead Edge Vacuum Feeder',
                    'Kecepatan Kerja' => '220 lembar/menit',
                    'Kontrol Fase' => '360° Digital Planetary Gear',
                ],
            ],
            [
                'id' => 'promo-nc-2200',
                'code' => 'NC-2200 [PROMO]',
                'name' => 'Thin Blade Slitter Scorer Machine (Cuci Gudang)',
                'category' => 'karton',
                'categoryLabel' => 'Dus Karton',
                'brand' => 'EMM PROMO',
                'image' => 'images/product/mesin4.png',
                'isPromo' => true,
                'promoTag' => 'OBRAL CUCI GUDANG',
                'shortDesc' => 'Unit promosi cuci gudang NC-2200 Thin Blade Slitter Scorer dengan pisau tungsten tipis dan penyetelan order otomatis. Stok terbatas di Gudang Kapuk.',
                'specs' => [
                    'Lebar Kerja Maks.' => '2200 mm',
                    'Konfigurasi Pisau' => '5 Blade + 8 Scorer',
                    'Status Unit' => 'Stok Gudang Kapuk (Promo)',
                    'Inspeksi Teknis' => 'Lulus Uji QC Teknisi EMM',
                    'Garansi Servis' => 'Tersedia Dukungan Purna Jual',
                ],
            ],
            [
                'id' => 'promo-guillotine-115',
                'code' => 'QZX-115 [REKONDISI]',
                'name' => 'QZX-115 Heavy-Duty Paper Cutting (Rekondisi QC)',
                'category' => 'grafika',
                'categoryLabel' => 'Mesin Grafika',
                'brand' => 'EMM REKONDISI',
                'image' => 'images/product/mesin1.png',
                'isPromo' => true,
                'promoTag' => 'REKONDISI QC',
                'shortDesc' => 'Unit rekondisi bersertifikasi inspeksi teknisi Eka Maju untuk pemotongan kertas presisi lebar 1150 mm dengan harga investasi sangat efisien.',
                'specs' => [
                    'Lebar Potong Maks.' => '1150 mm',
                    'Kondisi Unit' => 'Rekondisi Total & Kalibrasi',
                    'Sistem Kontrol' => 'Digital Backgauge Display',
                    'Lokasi Inspeksi' => 'Warehouse Kapuk, Jakarta',
                    'Status Penawaran' => 'Harga Khusus Terbatas',
                ],
            ],
        ];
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

