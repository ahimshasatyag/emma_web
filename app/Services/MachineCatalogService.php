<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class MachineCatalogService
{
    private const CACHE_TTL_SECONDS = 3600;

    /** @var array<string, array<int, array<string, mixed>>> */
    private array $memoizedCategories = [];

    /** @var array<string, array<int, array<string, mixed>>> */
    private array $memoizedSearchIndex = [];

    /**
     * Daftar 4 kategori utama beserta seluruh sub-kategori mesin (multi-bahasa ID/EN).
     *
     * @return array<int, array<string, mixed>>
     */
    public function categoryGroups(): array
    {
        $locale = app()->getLocale();
        if (isset($this->memoizedCategories[$locale])) {
            return $this->memoizedCategories[$locale];
        }

        $isEn = $locale === 'en';

        return $this->memoizedCategories[$locale] = [
            [
                'slug' => 'grafika',
                'name' => $isEn ? 'Graphic Machinery' : 'Mesin Grafika',
                'image' => 'images/red.png',
                'bg' => '#EF534B',
                'description' => $isEn
                    ? 'Offset printing, laminating, UV coating, die-cutting, paper cutting, and book finishing machinery for commercial printing and packaging.'
                    : 'Lini mesin cetak offset, laminating, UV coating, pond/die-cutting, potong kertas, hingga finishing buku untuk percetakan komersial dan kemasan.',
                'subcategories' => [
                    ['slug' => 'mesin-cetak-offset', 'name' => $isEn ? 'Offset Printing Machine' : 'Mesin Cetak Offset'],
                    ['slug' => 'mesin-coating-uv-waterbase', 'name' => $isEn ? 'UV / Waterbase Coating Machine' : 'Mesin Coating UV / Waterbase'],
                    ['slug' => 'mesin-computer-form', 'name' => $isEn ? 'Computer Form Machine' : 'Mesin Computer Form'],
                    ['slug' => 'mesin-laminating', 'name' => $isEn ? 'Laminating Machine' : 'Mesin Laminating'],
                    ['slug' => 'mesin-pembuat-kalender', 'name' => $isEn ? 'Calendar Making Machine' : 'Mesin Pembuat Kalender'],
                    ['slug' => 'mesin-pembuatan-buku', 'name' => $isEn ? 'Book Making Machine' : 'Mesin Pembuatan Buku'],
                    ['slug' => 'mesin-pemotong-kertas', 'name' => $isEn ? 'Paper Cutting Machine' : 'Mesin Pemotong Kertas'],
                    ['slug' => 'mesin-polimas-hot-stamping', 'name' => $isEn ? 'Hot Stamping / Foil Machine' : 'Mesin Polimas / Hot Stamping'],
                    ['slug' => 'mesin-pond-die-cutting', 'name' => $isEn ? 'Die-Cutting Machine' : 'Mesin Pond / Die-cutting'],
                    ['slug' => 'mesin-proses-cetak-plat', 'name' => $isEn ? 'Plate Making Machine' : 'Mesin Proses Cetak Plat'],
                    ['slug' => 'mesin-sablon-screen-printing-machine', 'name' => $isEn ? 'Screen Printing Machine' : 'Mesin Sablon / Screen Printing Machine'],
                    ['slug' => 'mesin-grafika-lainnya', 'name' => $isEn ? 'Other Graphic Machinery' : 'Mesin Grafika Lainnya'],
                ],
            ],
            [
                'slug' => 'pengemas',
                'name' => $isEn ? 'Packaging Machinery' : 'Mesin Pengemasan',
                'image' => 'images/grey.png',
                'bg' => '#5F5B61',
                'description' => $isEn
                    ? 'Food packaging forming, paper bowl, paper cup, rigid box, casemaker, envelope, and automatic industrial sealing machinery.'
                    : 'Solusi mesin pembentuk kemasan makanan, paper bowl, paper cup, rigid box, casemaker, amplop, hingga mesin sealer otomatis berstandar industri.',
                'subcategories' => [
                    ['slug' => 'mesin-casemaker', 'name' => $isEn ? 'Casemaker Machine' : 'Mesin Casemaker'],
                    ['slug' => 'mesin-high-frequency', 'name' => $isEn ? 'High Frequency Machine' : 'Mesin High Frequency'],
                    ['slug' => 'mesin-lem-lipat', 'name' => $isEn ? 'Folder Gluer Machine' : 'Mesin Lem & Lipat'],
                    ['slug' => 'mesin-lem-press', 'name' => $isEn ? 'Gluing & Pressing Machine' : 'Mesin Lem & Press'],
                    ['slug' => 'mesin-pembuat-amplop-kantong-makanan', 'name' => $isEn ? 'Envelope / Food Bag Machine' : 'Mesin Pembuat Amplop / Kantong Makanan'],
                    ['slug' => 'mesin-pembuat-rigid-box', 'name' => $isEn ? 'Rigid Box Making Machine' : 'Mesin Pembuat Rigid Box'],
                    ['slug' => 'mesin-sealer-pembuat-kemasan', 'name' => $isEn ? 'Sealer / Packaging Forming Machine' : 'Mesin Sealer / Pembuat Kemasan'],
                ],
            ],
            [
                'slug' => 'karton',
                'name' => $isEn ? 'Carton Box Machinery' : 'Mesin Karton Box',
                'image' => 'images/blue.png',
                'bg' => '#276169',
                'description' => $isEn
                    ? 'Complete corrugated box manufacturing equipment from flexo printer slotter, flute laminator, folder gluer, slitter scorer, to corrugated cardboard lines.'
                    : 'Peralatan lengkap manufaktur corrugated box mulai dari flexo printer slotter, flute laminator, folder gluer, slitter scorer, hingga corrugated cardboard line.',
                'subcategories' => [
                    ['slug' => 'mesin-cetak-flexo', 'name' => $isEn ? 'Flexo Printing Machine' : 'Mesin Cetak Flexo'],
                    ['slug' => 'mesin-jahit-lem', 'name' => $isEn ? 'Stitcher / Gluer Machine' : 'Mesin Jahit / Lem'],
                    ['slug' => 'mesin-laminator', 'name' => $isEn ? 'Flute Laminator Machine' : 'Mesin Laminator'],
                    ['slug' => 'mesin-slitter-mesin-sloter', 'name' => $isEn ? 'Slitter & Slotter Machine' : 'Mesin Slitter / Mesin Sloter'],
                    ['slug' => 'mesin-corrugated-cardboard-line', 'name' => $isEn ? 'Corrugated Cardboard Line' : 'Mesin Corrugated Cardboard Line'],
                ],
            ],
            [
                'slug' => 'plastik',
                'name' => $isEn ? 'Plastic Machinery' : 'Mesin Plastik',
                'image' => 'images/green.png',
                'bg' => '#79A941',
                'description' => $isEn
                    ? 'All-electric and servo-hydraulic plastic injection moulding, blow molding, vacuum forming, robot arms, and plastic factory auxiliary equipment.'
                    : 'Mesin plastic injection moulding all-electric dan servo-hydraulic, blow molding, vacuum forming, robot arm, serta peralatan auxiliary pabrik plastik.',
                'subcategories' => [
                    ['slug' => 'robot-arm', 'name' => 'Robot Arm'],
                    ['slug' => 'mesin-vacuum-forming-blow-molding', 'name' => $isEn ? 'Vacuum Forming & Blow Molding' : 'Mesin Vacuum Forming & Blow Molding'],
                    ['slug' => 'mesin-plastik-lainnya', 'name' => $isEn ? 'Other Plastic Machinery' : 'Mesin Plastik Lainnya'],
                    ['slug' => 'mesin-plastik-auxiliary', 'name' => $isEn ? 'Plastic Auxiliary Equipment' : 'Mesin Plastik Auxiliary'],
                    ['slug' => 'plastic-injection-moulding-machine', 'name' => 'Plastic Injection Moulding Machine'],
                    ['slug' => 'other', 'name' => 'Other'],
                ],
            ],
        ];
    }

    /**
     * Daftar kategori beserta jumlah unit mesin masing-masing.
     *
     * @return array<int, array<string, mixed>>
     */
    public function categoryGroupsWithCounts(): array
    {
        $locale = app()->getLocale();

        return Cache::remember("ekamaju.catalog.categories_with_counts.{$locale}.v1", self::CACHE_TTL_SECONDS, function (): array {
            $machines = $this->allMachines();

            return array_map(function (array $group) use ($machines): array {
                $group['machineCount'] = count(array_filter(
                    $machines,
                    fn (array $m): bool => $m['category'] === $group['slug']
                ));

                return $group;
            }, $this->categoryGroups());
        });
    }

    /**
     * Indeks pencarian mesin ringkas yang di-cache per bahasa untuk navbar & RFQ global.
     *
     * @return array<int, array<string, mixed>>
     */
    public function searchIndex(): array
    {
        $locale = app()->getLocale();
        if (isset($this->memoizedSearchIndex[$locale])) {
            return $this->memoizedSearchIndex[$locale];
        }

        return $this->memoizedSearchIndex[$locale] = Cache::remember(
            "ekamaju.catalog.search_index.{$locale}.v1",
            self::CACHE_TTL_SECONDS,
            function (): array {
                return array_map(
                    fn (array $m): array => [
                        'id' => $m['id'],
                        'slug' => $m['slug'] ?? $m['id'],
                        'code' => $m['code'],
                        'name' => $m['name'],
                        'brand' => $m['brand'] ?? '',
                        'category' => $m['category'],
                        'categoryLabel' => $m['categoryLabel'] ?? '',
                        'subcategory' => $m['subcategory'] ?? '',
                        'subcategoryLabel' => $m['subcategoryLabel'] ?? '',
                        'shortDesc' => $m['shortDesc'] ?? '',
                        'isHot' => (bool) ($m['isHot'] ?? false),
                        'url' => route('product.detail', [
                            'category' => $m['category'],
                            'slug' => $m['slug'] ?? $m['id'],
                        ]),
                    ],
                    $this->allMachines()
                );
            }
        );
    }

    /**
     * Bersihkan seluruh cache katalog saat data produk diperbarui.
     */
    public function clearCache(): void
    {
        $this->memoizedCategories = [];
        $this->memoizedSearchIndex = [];
        foreach (['id', 'en'] as $loc) {
            Cache::forget("ekamaju.catalog.categories_with_counts.{$loc}.v1");
            Cache::forget("ekamaju.catalog.search_index.{$loc}.v1");
        }
        Cache::forget('ekamaju.sitemap.xml.v1');
    }

    /**
     * Cari kategori berdasarkan slug.
     *
     * @return array<string, mixed>|null
     */
    public function findCategory(string $slug): ?array
    {
        return collect($this->categoryGroups())->firstWhere('slug', $slug);
    }

    /**
     * Ambil seluruh unit mesin pada kategori tertentu.
     *
     * @return array<int, array<string, mixed>>
     */
    public function machinesByCategory(string $category): array
    {
        return array_values(array_filter(
            $this->allMachines(),
            fn (array $m): bool => $m['category'] === $category
        ));
    }

    /**
     * Cari satu unit mesin berdasarkan kategori dan slug.
     *
     * @return array<string, mixed>|null
     */
    public function findMachine(string $category, string $slug): ?array
    {
        return collect($this->allMachines())->first(
            fn (array $m): bool => $m['category'] === $category && $m['slug'] === $slug
        );
    }

    /**
     * Ambil unit mesin terkait dalam kategori yang sama (selain slug aktif).
     *
     * @return array<int, array<string, mixed>>
     */
    public function relatedMachines(string $category, string $excludeSlug, int $limit = 3): array
    {
        return array_values(array_slice(array_filter(
            $this->allMachines(),
            fn (array $m): bool => $m['category'] === $category && $m['slug'] !== $excludeSlug
        ), 0, $limit));
    }

    /**
     * Katalog terpusat seluruh unit mesin (siap diganti Eloquent Machine::with(...)).
     *
     * @return array<int, array<string, mixed>>
     */
    public function allMachines(): array
    {
        $items = $this->rawMachines();
        if (app()->getLocale() !== 'en') {
            return $items;
        }

        $catNames = [];
        $subNames = [];
        foreach ($this->categoryGroups() as $group) {
            $catNames[$group['slug']] = $group['name'];
            foreach ($group['subcategories'] as $sub) {
                $subNames[$sub['slug']] = $sub['name'];
            }
        }

        $enPack = trans('machines');
        $enItems = is_array($enPack['items'] ?? null) ? $enPack['items'] : [];
        $enSpecKeys = is_array($enPack['spec_keys'] ?? null) ? $enPack['spec_keys'] : [];

        return array_map(function (array $m) use ($catNames, $subNames, $enItems, $enSpecKeys): array {
            if (isset($catNames[$m['category']])) {
                $m['categoryLabel'] = $catNames[$m['category']];
            }
            if (! empty($m['subcategory']) && isset($subNames[$m['subcategory']])) {
                $m['subcategoryLabel'] = $subNames[$m['subcategory']];
            }
            if (isset($enItems[$m['id']])) {
                $m = array_merge($m, $enItems[$m['id']]);
            }
            if (! empty($m['specs']) && is_array($m['specs'])) {
                $translatedSpecs = [];
                foreach ($m['specs'] as $k => $v) {
                    $newKey = $enSpecKeys[$k] ?? $k;
                    $translatedSpecs[$newKey] = is_string($v)
                        ? str_replace(['lbr/jam', 'pcs/menit', 'm/menit', 'botol/jam', 'siklus/menit', 'Tersedia'], ['sheets/hr', 'pcs/min', 'm/min', 'bottles/hr', 'cycles/min', 'Available'], $v)
                        : $v;
                }
                $m['specs'] = $translatedSpecs;
            }

            return $m;
        }, $items);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function rawMachines(): array
    {
        return [
            // ================= MESIN GRAFIKA =================
            [
                'id' => 'aem-1080q',
                'slug' => 'aem-1080q',
                'code' => 'AEM-1080Q',
                'name' => 'Automatic Die Cutting With Waste Clearance',
                'category' => 'grafika',
                'categoryLabel' => 'Mesin Grafika',
                'subcategory' => 'mesin-pond-die-cutting',
                'subcategoryLabel' => 'Mesin Pond / Die-cutting',
                'brand' => 'AOER / AEM',
                'image' => 'images/product/mesin1.png',
                'isHot' => true,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin pond otomatis berkecepatan tinggi dengan unit pembersihan limbah (stripping) terintegrasi untuk kemasan karton lipat presisi.',
                'description' => 'AEM-1080Q dirancang untuk industri percetakan kemasan karton lipat, kosmetik, farmasi, hingga consumer goods yang menuntut akurasi registrasi tinggi dan kecepatan produksi optimal. Dilengkapi sistem pembersihan limbah (waste clearance) otomatis serta gripper bar presisi untuk meminimalkan waktu setup dan meningkatkan output harian pabrik Anda.',
                'features' => [
                    'Sistem stripping (pembersihan limbah) 3-frame terintegrasi untuk efisiensi pasca-pond.',
                    'Kontrol PLC layar sentuh dengan diagnosa gangguan real-time dan memori order.',
                    'Gripper bar paduan aluminium berkekuatan tinggi untuk registrasi stabil pada kecepatan 7.500 lbr/jam.',
                    'Sistem pelumasan otomatis dengan pendingin oli untuk daya tahan komponen jangka panjang.',
                ],
                'specs' => [
                    'Ukuran Kertas Maks.' => '1080 × 780 mm',
                    'Ukuran Kertas Min.' => '400 × 360 mm',
                    'Kecepatan Maks.' => '7.500 lembar/jam',
                    'Tekanan Pond' => '300 Ton',
                    'Sistem Kontrol' => 'PLC + Gripper Bar Presisi',
                    'Daya Listrik' => '22 kW (3 Phase)',
                ],
            ],
            [
                'id' => 'autoprint-fine-coat',
                'slug' => 'autoprint-fine-coat',
                'code' => 'FINE COAT 80',
                'name' => 'Autoprint Fine Coat 80 UV & Aqueous Coater',
                'category' => 'grafika',
                'categoryLabel' => 'Mesin Grafika',
                'subcategory' => 'mesin-coating-uv-waterbase',
                'subcategoryLabel' => 'Mesin Coating UV / Waterbase',
                'brand' => 'AUTOPRINT',
                'image' => 'images/product/mesin6.png',
                'isHot' => false,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin pelapis UV dan aqueous berkecepatan tinggi untuk hasil finishing cetak mengkilap maupun doff yang seragam.',
                'description' => 'Autoprint Fine Coat 80 menawarkan fleksibilitas pelapisan varnish UV maupun waterbase (aqueous) dengan hasil permukaan halus, merata, dan tahan gores. Cocok untuk commercial printing, sampul buku, brosur premium, serta dus kemasan.',
                'features' => [
                    'Mendukung aplikasi UV gloss, UV matte, hingga aqueous coating dalam satu mesin.',
                    'Dilengkapi lampu UV intensitas tinggi dan konveyor IR untuk pengeringan instan.',
                    'Sistem feeder otomatis dengan deteksi double-sheet untuk mencegah kertas macet.',
                    'Perawatan roller anilox/doctor blade yang mudah dengan sistem sirkulasi cepat.',
                ],
                'specs' => [
                    'Lebar Kertas Maks.' => '800 × 1060 mm',
                    'Gramatur Kertas' => '130 – 500 gsm',
                    'Kecepatan Produksi' => '4.500 lembar/jam',
                    'Sistem Pengering' => 'UV Lamp + IR Conveyor',
                    'Aplikasi' => 'Kemasan & Commercial Print',
                    'Daya Listrik' => '18 kW (3 Phase)',
                ],
            ],
            [
                'id' => 'qzx-920',
                'slug' => 'qzx-920',
                'code' => 'QZX-920',
                'name' => 'Program Controlled Hydraulic Paper Cutting',
                'category' => 'grafika',
                'categoryLabel' => 'Mesin Grafika',
                'subcategory' => 'mesin-pemotong-kertas',
                'subcategoryLabel' => 'Mesin Pemotong Kertas',
                'brand' => 'EMM GRAFIKA',
                'image' => 'images/product/mesin2.png',
                'isHot' => false,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin potong kertas hidrolik dengan kontrol program digital layar sentuh, sensor keselamatan inframerah, dan meja berlapis krom.',
                'description' => 'QZX-920 merupakan mesin potong kertas guillotine hidrolik berpresisi tinggi yang ideal untuk percetakan offset, digital print skala besar, dan pabrik buku. Meja berlapis krom dengan bantalan udara (air cushion) memudahkan operator memindahkan tumpukan kertas berat tanpa menggores permukaan cetak.',
                'features' => [
                    'Layar sentuh warna dengan kapasitas penyimpanan ratusan program potong otomatis.',
                    'Sensor tirai cahaya inframerah (IR Light Curtain) berstandar keselamatan CE.',
                    'Bantalan udara (air cushion) pada meja krom untuk pergerakan kertas yang ringan.',
                    'Ball screw presisi tinggi menjamin akurasi pemotongan hingga ±0.01 mm.',
                ],
                'specs' => [
                    'Lebar Potong Maks.' => '920 mm',
                    'Tinggi Tumpukan' => '130 mm',
                    'Akurasi Positioning' => '±0.01 mm',
                    'Sistem Keamanan' => 'IR Light Curtain CE',
                    'Meja Kerja' => 'Chrome Plated + Air Cushion',
                    'Daya Motor Utama' => '4.0 kW (3 Phase)',
                ],
            ],
            [
                'id' => 'fm-1080',
                'slug' => 'fm-1080',
                'code' => 'FM-1080',
                'name' => 'Automatic Thermal Film Laminating Machine',
                'category' => 'grafika',
                'categoryLabel' => 'Mesin Grafika',
                'subcategory' => 'mesin-laminating',
                'subcategoryLabel' => 'Mesin Laminating',
                'brand' => 'JIALITE',
                'image' => 'images/product/mesin5.png',
                'isHot' => true,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin laminasi film termal otomatis penuh dengan sistem pemanas oli elektromagnetik yang stabil dan pemotong lembaran otomatis.',
                'description' => 'FM-1080 menghadirkan proses laminasi film BOPP/PET termal berkecepatan tinggi dengan kestabilan suhu menyeluruh berkat teknologi electromagnetic oil heating. Dilengkapi pemotong otomatis anti-kerut dan stacker rapi untuk alur produksi non-stop.',
                'features' => [
                    'Pemanasan oli elektromagnetik cepat dengan toleransi suhu sangat stabil (±1°C).',
                    'High-speed vacuum feeder otomatis dengan overlap control presisi.',
                    'Unit anti-curl (pelurus kertas) terintegrasi untuk hasil laminasi rata sempurna.',
                    'Pemisahan lembaran otomatis menggunakan pneumatic tearing & slitting wheel.',
                ],
                'specs' => [
                    'Ukuran Lembar Maks.' => '1080 × 1040 mm',
                    'Kecepatan Laminasi' => '0 – 60 m/menit',
                    'Sistem Pemanas' => 'Electromagnetic Oil Heating',
                    'Feeder' => 'High-Speed Vacuum Feeder',
                    'Kompatibilitas Film' => 'BOPP / PET / Thermal',
                    'Gramatur Kertas' => '105 – 500 gsm',
                ],
            ],
            [
                'id' => 'promo-guillotine-115',
                'slug' => 'promo-guillotine-115',
                'code' => 'QZX-115 [REKONDISI]',
                'name' => 'QZX-115 Heavy-Duty Paper Cutting (Rekondisi QC)',
                'category' => 'grafika',
                'categoryLabel' => 'Mesin Grafika',
                'subcategory' => 'mesin-pemotong-kertas',
                'subcategoryLabel' => 'Mesin Pemotong Kertas',
                'brand' => 'EMM REKONDISI',
                'image' => 'images/product/mesin1.png',
                'isHot' => false,
                'isPromo' => true,
                'promoTag' => 'REKONDISI QC',
                'shortDesc' => 'Unit rekondisi bersertifikasi inspeksi teknisi Eka Maju untuk pemotongan kertas presisi lebar 1150 mm dengan harga investasi sangat efisien.',
                'description' => 'Unit rekondisi resmi PT. Eka Maju Mesinindo yang telah melalui kalibrasi ulang, penggantian komponen aus, serta uji beban penuh oleh tim teknisi berpengalaman di Warehouse Kapuk, Jakarta.',
                'features' => [
                    'Lulus uji Quality Control menyeluruh oleh tim teknisi resmi Eka Maju.',
                    'Lebar potong 1150 mm cocok untuk ukuran plano besar.',
                    'Tersedia jadwal inspeksi langsung dan uji coba mesin di Gudang Kapuk.',
                    'Dukungan suku cadang dan teknisi purna jual tetap terjamin.',
                ],
                'specs' => [
                    'Lebar Potong Maks.' => '1150 mm',
                    'Kondisi Unit' => 'Rekondisi Total & Kalibrasi',
                    'Sistem Kontrol' => 'Digital Backgauge Display',
                    'Lokasi Inspeksi' => 'Warehouse Kapuk, Jakarta',
                    'Status Penawaran' => 'Harga Khusus Terbatas',
                ],
            ],

            // ================= MESIN PENGEMASAN =================
            [
                'id' => 'jbz-35s',
                'slug' => 'jbz-35s',
                'code' => 'JBZ-35S',
                'name' => 'Automatic Paper Bowl Forming Machine',
                'category' => 'pengemas',
                'categoryLabel' => 'Mesin Pengemas',
                'subcategory' => 'mesin-sealer-pembuat-kemasan',
                'subcategoryLabel' => 'Mesin Sealer / Pembuat Kemasan',
                'brand' => 'SINI / JBZ',
                'image' => 'images/product/mesin3.png',
                'isHot' => true,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin pembentuk mangkuk kertas otomatis rangka pelat baja utuh dengan pelumasan oil-poured untuk produksi kemasan F&B higienis.',
                'description' => 'JBZ-35S dirancang khusus untuk memproduksi mangkuk kertas (paper bowl) ukuran 12 oz hingga 45 oz secara kontinu. Struktur rangka pelat baja utuh meminimalkan getaran dan memperpanjang usia pakai mekanisme cam.',
                'features' => [
                    'Konstruksi rangka whole steel plate yang kokoh dan minim getaran.',
                    'Sistem pelumasan oil-poured otomatis menjaga performa kerja 24 jam.',
                    'Mendukung penggantian cetakan (multi-mold) untuk berbagai diameter mangkuk.',
                    'Proses curling tepi dan knurling bawah presisi untuk hasil anti-bocor.',
                ],
                'specs' => [
                    'Kapasitas Mangkuk' => '12 – 45 oz (Multi-Mold)',
                    'Kecepatan Produksi' => '45 – 55 pcs/menit',
                    'Konstruksi Rangka' => 'Whole Steel Plate Frame',
                    'Material Kertas' => 'Single / Double PE Coated',
                    'Sistem Pelumasan' => 'Automatic Oil-Poured',
                    'Daya Listrik' => '5.5 kW (3 Phase)',
                ],
            ],
            [
                'id' => 'fhj-at-iii',
                'slug' => 'fhj-at-iii',
                'code' => 'FHJ-AT III',
                'name' => 'Automatic Paper Bag & Lunch Box Forming Machine',
                'category' => 'pengemas',
                'categoryLabel' => 'Mesin Pengemas',
                'subcategory' => 'mesin-pembuat-amplop-kantong-makanan',
                'subcategoryLabel' => 'Mesin Pembuat Amplop / Kantong Makanan',
                'brand' => 'EMM PACKAGING',
                'image' => 'images/product/mesin8.png',
                'isHot' => false,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin pembentuk kantong kertas dan kotak makan kertas otomatis ramah lingkungan dengan pergantian cetakan cepat dan akurat.',
                'description' => 'FHJ-AT III menjawab tingginya permintaan kemasan food-grade ramah lingkungan seperti paper lunch box, take-away tray, dan kantong makanan kertas. Menggunakan sistem pemanas PID dual-zone untuk perekatan rapi tanpa lem tambahan pada kertas PE coated.',
                'features' => [
                    'Pergantian mold cepat untuk memproduksi lunch box, boat tray, maupun burger box.',
                    'Vacuum suction auto feeder menjamin pengumpanan lembar karton presisi.',
                    'Dual-zone PID temperature controller untuk penyegelan panas yang konsisten.',
                    'Penghitung otomatis (auto counter & stacker) memudahkan pengemasan hasil.',
                ],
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
                'slug' => 'jbz-12h',
                'code' => 'JBZ-12H',
                'name' => 'High-Speed Paper Cup Forming Machine',
                'category' => 'pengemas',
                'categoryLabel' => 'Mesin Pengemas',
                'subcategory' => 'mesin-sealer-pembuat-kemasan',
                'subcategoryLabel' => 'Mesin Sealer / Pembuat Kemasan',
                'brand' => 'SINI / JBZ',
                'image' => 'images/product/mesin3.png',
                'isHot' => true,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin pembuat gelas kertas berkecepatan tinggi dengan ultrasonic side sealing dan deteksi optik otomatis untuk kualitas konsisten.',
                'description' => 'JBZ-12H menawarkan kecepatan tinggi 80–100 gelas per menit untuk produksi gelas kopi panas maupun minuman dingin. Teknologi ultrasonic side sealing menghasilkan sambungan rapi dan kuat baik untuk single maupun double PE coated paper.',
                'features' => [
                    'Ultrasonic side sealing berpresisi tinggi untuk sambungan anti-rembes.',
                    'Dual station rotary bottom knurling meningkatkan kekuatan dasar gelas.',
                    'Sensor optik otomatis mendeteksi cacat kertas dan menghentikan mesin secara aman.',
                    'Konsumsi energi efisien dengan sistem open-cam berkecepatan tinggi.',
                ],
                'specs' => [
                    'Ukuran Gelas' => '3 – 16 oz',
                    'Kecepatan Produksi' => '80 – 100 pcs/menit',
                    'Side Sealing' => 'Ultrasonic Welding',
                    'Bottom Knurling' => 'Dual Station Rotary',
                    'Sistem Inspeksi' => 'Optical Fault Sensor',
                ],
            ],
            [
                'id' => 'rb-600a',
                'slug' => 'rb-600a',
                'code' => 'RB-600A',
                'name' => 'Automatic Rigid Box Making & Wrapping Line',
                'category' => 'pengemas',
                'categoryLabel' => 'Mesin Pengemas',
                'subcategory' => 'mesin-pembuat-rigid-box',
                'subcategoryLabel' => 'Mesin Pembuat Rigid Box',
                'brand' => 'EMM PACKAGING',
                'image' => 'images/product/mesin8.png',
                'isHot' => false,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Lini otomatis pembuat kotak kaku (rigid box) premium untuk kemasan smartphone, perhiasan, kosmetik, dan hampers eksklusif.',
                'description' => 'RB-600A menggabungkan unit gluing, visual positioning berbasis kamera, serta wrapping otomatis untuk memproduksi rigid box berpresisi tinggi dengan sudut tajam dan permukaan bebas gelembung.',
                'features' => [
                    'Sistem visual camera positioning dengan akurasi registrasi ±0.1 mm.',
                    'Unit pengeleman otomatis dengan kontrol viskositas lem stabil.',
                    'Mampu menangani berbagai ukuran box premium dengan memori setup digital.',
                    'Hasil lipatan sudut rapi tanpa kerutan pada kertas fancy maupun art paper.',
                ],
                'specs' => [
                    'Ukuran Box Maks.' => '400 × 300 × 120 mm',
                    'Akurasi Positioning' => '±0.1 mm (Dual Camera)',
                    'Kecepatan Produksi' => '25 – 35 box/menit',
                    'Sistem Kontrol' => 'Servo PLC + HMI Touchscreen',
                    'Daya Listrik' => '14 kW (3 Phase)',
                ],
            ],

            // ================= MESIN KARTON BOX =================
            [
                'id' => 'zh-880pfth',
                'slug' => 'zh-880pfth',
                'code' => 'ZH-880PFTH',
                'name' => 'HOSON Automatic Crash-Lock Folder Gluer Machine',
                'category' => 'karton',
                'categoryLabel' => 'Mesin Karton Box',
                'subcategory' => 'mesin-jahit-lem',
                'subcategoryLabel' => 'Mesin Jahit / Lem',
                'brand' => 'HOSON',
                'image' => 'images/product/mesin4.png',
                'isHot' => true,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin lipat dan lem dus karton otomatis untuk straight-line, crash-lock bottom, serta 4 & 6 corner box dengan akurasi registrasi tinggi.',
                'description' => 'HOSON ZH-880PFTH merupakan mesin folder gluer berkecepatan hingga 300 meter/menit yang sangat fleksibel untuk memproduksi berbagai model dus kemasan mulai dari straight line, lock bottom, hingga 4 dan 6 corner box.',
                'features' => [
                    'Motorized carrier memory mempercepat pergantian ukuran order hanya dalam hitungan menit.',
                    'Mendukung straight-line, crash-lock bottom, serta 4 & 6 corner box.',
                    'Sistem lem lower disc dan cold glue spray yang presisi dan hemat perekat.',
                    'Unit press conveyor pneumatik menjamin hasil perekatan kuat dan rata.',
                ],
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
                'slug' => 'ym-1450',
                'code' => 'YM-1450',
                'name' => 'Automatic High-Speed Flute Laminator',
                'category' => 'karton',
                'categoryLabel' => 'Mesin Karton Box',
                'subcategory' => 'mesin-laminator',
                'subcategoryLabel' => 'Mesin Laminator',
                'brand' => 'JIALITE',
                'image' => 'images/product/mesin5.png',
                'isHot' => true,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin laminasi kertas top sheet ke karton gelombang (corrugated flute) otomatis penuh dengan sensor servo tanpa benturan.',
                'description' => 'YM-1450 dirancang untuk melaminasi lembaran cetak top sheet ke karton gelombang (flute A, B, C, E, F maupun 5-ply board) secara otomatis dengan kecepatan hingga 12.000 lembar/jam dan presisi front-lay servo.',
                'features' => [
                    'Front-lay servo alignment menjaga keselarasan top sheet & bottom sheet tanpa benturan.',
                    'Auto circulation glue tank mencegah penggumpalan lem dan menjaga ketebalan seragam.',
                    'Kompatibel untuk berbagai jenis flute (A, B, C, E, F) hingga 5-ply corrugated.',
                    'Sistem kontrol layar sentuh memudahkan kalibrasi panjang lembar secara instan.',
                ],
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
                'slug' => 'km-2200',
                'code' => 'KM-2200',
                'name' => 'Flexo Printer Slotter Die-Cutter Line',
                'category' => 'karton',
                'categoryLabel' => 'Mesin Karton Box',
                'subcategory' => 'mesin-cetak-flexo',
                'subcategoryLabel' => 'Mesin Cetak Flexo',
                'brand' => 'EMM KARTON',
                'image' => 'images/product/mesin2.png',
                'isHot' => true,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Lini cetak flexo, slotting, dan rotary die-cutting otomatis untuk produksi karton box gelombang skala pabrik besar.',
                'description' => 'KM-2200 mengintegrasikan proses pencetakan flexo 2–4 warna, slotting, creasing, dan rotary die-cutting dalam satu lini terpadu berkecepatan hingga 220 lembar/menit untuk pabrik corrugated box modern.',
                'features' => [
                    'Lead edge vacuum feeder memastikan pengumpanan karton melengkung tetap lancar.',
                    'Kontrol fase 360° digital planetary gear dapat disetel saat mesin berjalan maupun berhenti.',
                    'Sistem cuci tinta otomatis menghemat waktu pergantian warna dan pemakaian air.',
                    'Unit rotary die-cutter dengan kompensasi kecepatan anvil otomatis.',
                ],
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
                'slug' => 'promo-nc-2200',
                'code' => 'NC-2200 [PROMO]',
                'name' => 'Thin Blade Slitter Scorer Machine (Cuci Gudang)',
                'category' => 'karton',
                'categoryLabel' => 'Mesin Karton Box',
                'subcategory' => 'mesin-slitter-mesin-sloter',
                'subcategoryLabel' => 'Mesin Slitter / Mesin Sloter',
                'brand' => 'EMM PROMO',
                'image' => 'images/product/mesin4.png',
                'isHot' => false,
                'isPromo' => true,
                'promoTag' => 'OBRAL CUCI GUDANG',
                'shortDesc' => 'Unit promosi cuci gudang NC-2200 Thin Blade Slitter Scorer dengan pisau tungsten tipis dan penyetelan order otomatis. Stok terbatas di Gudang Kapuk.',
                'description' => 'Unit promosi terbatas NC-2200 Thin Blade Slitter Scorer menghasilkan potongan tepi karton gelombang yang bersih tanpa serabut dengan pisau tungsten carbide tipis serta sistem pengasah otomatis.',
                'features' => [
                    'Konfigurasi 5 pisau tungsten tipis + 8 roda scorer untuk hasil potong rapi.',
                    'Stok ready di Warehouse Kapuk, Jakarta dengan harga penawaran khusus.',
                    'Lulus inspeksi teknis menyeluruh oleh tim QC PT. Eka Maju Mesinindo.',
                    'Tersedia dukungan instalasi, training operator, dan layanan purna jual.',
                ],
                'specs' => [
                    'Lebar Kerja Maks.' => '2200 mm',
                    'Konfigurasi Pisau' => '5 Blade + 8 Scorer',
                    'Status Unit' => 'Stok Gudang Kapuk (Promo)',
                    'Inspeksi Teknis' => 'Lulus Uji QC Teknisi EMM',
                    'Garansi Servis' => 'Tersedia Dukungan Purna Jual',
                ],
            ],

            // ================= MESIN PLASTIK =================
            [
                'id' => 'de-series',
                'slug' => 'de-series',
                'code' => 'DE SERIES',
                'name' => 'Tederic DE Series All-Electric Injection Molding',
                'category' => 'plastik',
                'categoryLabel' => 'Mesin Plastik',
                'subcategory' => 'plastic-injection-moulding-machine',
                'subcategoryLabel' => 'Plastic Injection Moulding Machine',
                'brand' => 'TEDERIC',
                'image' => 'images/product/mesin7.png',
                'isHot' => true,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin cetak injeksi full-elektrik berbasis platform Tederic DREAM dengan teknologi direct driving super responsif dan hemat daya.',
                'description' => 'Tederic DE Series adalah mesin injeksi plastik all-electric generasi terbaru yang menggabungkan presisi tingkat mikron, kebersihan ruang produksi bebas oli, serta efisiensi energi hingga 50% dibanding mesin hidrolik konvensional.',
                'features' => [
                    'Full all-electric direct drive memberikan respon injeksi ultra-cepat dan hening.',
                    'Penghematan listrik hingga 50% dengan repeatability berat produk ≤ 0.1%.',
                    'Ideal untuk komponen medis, optik, elektronik presisi, dan kemasan cleanroom.',
                    'Didukung penuh tim instalasi dan purna jual resmi PT. Eka Maju Mesinindo.',
                ],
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
                'slug' => 'dh-series',
                'code' => 'DH SERIES',
                'name' => 'Tederic DH Series Servo-Hydraulic Injection Molding',
                'category' => 'plastik',
                'categoryLabel' => 'Mesin Plastik',
                'subcategory' => 'plastic-injection-moulding-machine',
                'subcategoryLabel' => 'Plastic Injection Moulding Machine',
                'brand' => 'TEDERIC',
                'image' => 'images/product/mesin7.png',
                'isHot' => false,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin injeksi plastik servo-hidrolik serbaguna berkinerja tinggi untuk komponen otomotif, rumah tangga, dan kemasan berdinding tipis.',
                'description' => 'Tederic DH Series mengandalkan sistem pompa servo closed-loop dan struktur platen berketahanan tinggi untuk produksi massal suku cadang otomotif, perabot rumah tangga, hingga thin-wall container.',
                'features' => [
                    'Closed-loop servo hydraulic pump mengoptimalkan konsumsi daya sesuai siklus.',
                    'High-rigidity box platen menjaga keseragaman clamping dan umur cetakan (mold).',
                    'Kontroler KEBA responsif dengan antarmuka intuitif untuk monitoring siklus.',
                    'Tersedia rentang tonase luas dari 900 kN hingga 12.000 kN.',
                ],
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
                'slug' => 'yan-hing-sp-x',
                'code' => 'DF / SP-X SERIES',
                'name' => 'Yan Hing High-Precision Injection & Blow Molding',
                'category' => 'plastik',
                'categoryLabel' => 'Mesin Plastik',
                'subcategory' => 'mesin-vacuum-forming-blow-molding',
                'subcategoryLabel' => 'Mesin Vacuum Forming & Blow Molding',
                'brand' => 'YAN HING GROUP',
                'image' => 'images/product/mesin7.png',
                'isHot' => false,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Mesin injeksi & extrusion blow molding presisi tinggi untuk produksi botol HDPE, jerrycan industri, hingga wadah farmasi dan pelumas.',
                'description' => 'Yan Hing DF / SP-X Series dirancang untuk kestabilan ketebalan dinding botol dan jerrycan dengan dukungan 100-point Moog parison controller serta sistem clamping tie-barless yang memudahkan pergantian cetakan.',
                'features' => [
                    '100-Point Moog Parison Controller untuk distribusi ketebalan dinding botol presisi.',
                    'Sistem clamping tie-barless direct linear mempermudah pemasangan mold.',
                    'Tersedia konfigurasi single maupun double station sesuai target kapasitas.',
                    'Cocok untuk material HDPE, PP, PVC, hingga LDPE food-grade & industri.',
                ],
                'specs' => [
                    'Volume Wadah' => '50 ml – 20 Liter',
                    'Material' => 'HDPE / PP / PVC / LDPE',
                    'Kontrol Parison' => '100-Point Moog Parison',
                    'Sistem Clamping' => 'Tie-Barless Direct Linear',
                    'Stasiun' => 'Single / Double Station',
                ],
            ],
            [
                'id' => 'topstar-robot-arm',
                'slug' => 'topstar-robot-arm',
                'code' => 'TOPSTAR SW-SERIES',
                'name' => 'Topstar 3-Axis & 5-Axis Servo Robot Arm',
                'category' => 'plastik',
                'categoryLabel' => 'Mesin Plastik',
                'subcategory' => 'robot-arm',
                'subcategoryLabel' => 'Robot Arm',
                'brand' => 'TOPSTAR',
                'image' => 'images/product/mesin7.png',
                'isHot' => true,
                'isPromo' => false,
                'promoTag' => '',
                'shortDesc' => 'Lengan robot servo otomatis untuk pengambilan produk injeksi plastik, insert molding, dan penumpukan rapi berkecepatan tinggi.',
                'description' => 'Topstar SW-Series mengotomatisasi pengambilan produk dari mesin injection molding sehingga mempercepat cycle time, menjaga kebersihan produk, dan mengurangi ketergantungan tenaga kerja manual.',
                'features' => [
                    'Penggerak full AC servo dengan repeat accuracy hingga ±0.05 mm.',
                    'Terintegrasi standar komunikasi EUROMAP 67 untuk semua merek mesin injeksi.',
                    'Mendukung aplikasi take-out, in-mold labeling (IML), dan stacking otomatis.',
                    'Hand-held teach pendant intuitif untuk pemrograman cepat di lantai pabrik.',
                ],
                'specs' => [
                    'Sumbu Gerak' => '3-Axis / 5-Axis Full Servo',
                    'Kompatibilitas Mesin' => '80 – 1.600 Ton Injection',
                    'Akurasi Repetisi' => '±0.05 mm',
                    'Antarmuka' => 'EUROMAP 67 Standard',
                    'Aplikasi' => 'Take-out, Insert & Stacking',
                ],
            ],
        ];
    }
}

