<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class MediaController extends Controller
{
    /**
     * Halaman utama Media (Featured Kiri + 4 Berita Kanan + tombol Lihat berita lainnya).
     */
    public function index(): View
    {
        $articles = $this->defaultArticles();
        $categories = $this->defaultCategories($articles);

        $seo = [
            'title' => __('pages.media.title') . ' — PT. Eka Maju Mesinindo',
            'description' => __('pages.media.subtitle'),
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home')],
                ['name' => __('pages.media.title'), 'url' => route('media')],
            ],
        ];

        return view('pages.media.media', compact('seo', 'categories', 'articles'));
    }

    /**
     * Halaman List Semua Media (Grid lengkap + Filter Kategori + Pencarian).
     */
    public function all(): View
    {
        $articles = $this->defaultArticles();
        $categories = $this->defaultCategories($articles);
        $activeCategory = request()->query('kategori', 'all');

        $seo = [
            'title' => __('pages.media.all_title') . ' — PT. Eka Maju Mesinindo',
            'description' => __('pages.media.all_subtitle'),
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home')],
                ['name' => __('pages.media.title'), 'url' => route('media')],
                ['name' => __('pages.media.all_title'), 'url' => route('media.all')],
            ],
        ];

        return view('pages.media.all', compact('seo', 'categories', 'articles', 'activeCategory'));
    }

    /**
     * Halaman Detail Media berdasarkan slug artikel.
     */
    public function show(string $slug): View
    {
        $articles = $this->defaultArticles();
        $article = null;

        foreach ($articles as $item) {
            if ($item['id'] === $slug) {
                $article = $item;
                break;
            }
        }

        if (! $article) {
            abort(404);
        }

        $relatedArticles = array_values(array_filter(
            $articles,
            fn (array $item): bool => $item['id'] !== $slug,
        ));
        $relatedArticles = array_slice($relatedArticles, 0, 3);

        $articleUrl = route('media.show', $article['id']);
        $articleImg = ! empty($article['image']) ? asset($article['image']) : asset('images/logo_icon.png');

        $seo = [
            'title' => $article['title'] . ' — PT. Eka Maju Mesinindo',
            'description' => $article['excerpt'],
            'image' => $articleImg,
            'type' => 'article',
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home')],
                ['name' => __('pages.media.title'), 'url' => route('media')],
                ['name' => $article['title'], 'url' => $articleUrl],
            ],
            'schema' => [
                '@type' => 'NewsArticle',
                'headline' => $article['title'],
                'description' => $article['excerpt'],
                'image' => [$articleImg],
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id' => $articleUrl,
                ],
                'author' => [
                    '@type' => 'Organization',
                    'name' => 'PT. Eka Maju Mesinindo',
                ],
                'publisher' => [
                    '@type' => 'Organization',
                    'name' => 'PT. Eka Maju Mesinindo',
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => asset('images/logo_icon.png'),
                    ],
                ],
            ],
        ];

        return view('pages.media.detail', compact('seo', 'article', 'relatedArticles'));
    }

    /**
     * @param array<int, array<string, mixed>> $articles
     * @return array<int, array<string, string>>
     */
    private function defaultCategories(array $articles): array
    {
        $isEn = app()->getLocale() === 'en';

        return [
            ['slug' => 'all', 'label' => ($isEn ? 'All' : 'Semua') . ' (' . count($articles) . ')'],
            ['slug' => 'pameran', 'label' => $isEn ? 'Exhibitions' : 'Pameran'],
            ['slug' => 'mesin-baru', 'label' => $isEn ? 'Machinery' : 'Mesin'],
            ['slug' => 'perusahaan', 'label' => $isEn ? 'Information' : 'Informasi'],
        ];
    }

    /**
     * Daftar slug seluruh artikel Media untuk dynamic sitemap.xml.
     *
     * @return array<int, string>
     */
    public function articleSlugs(): array
    {
        return array_column($this->rawArticles(), 'id');
    }

    /**
     * Daftar artikel Media (multi-bahasa ID & EN).
     *
     * @return array<int, array<string, mixed>>
     */
    private function defaultArticles(): array
    {
        $isEn = app()->getLocale() === 'en';
        $enMap = $isEn ? trans('media_articles') : [];
        $categoryLabels = $isEn
            ? ['pameran' => 'Exhibitions', 'mesin-baru' => 'Machinery', 'perusahaan' => 'Information']
            : ['pameran' => 'Pameran', 'mesin-baru' => 'Mesin', 'perusahaan' => 'Informasi'];

        $articles = $this->rawArticles();

        return array_map(function (array $article) use ($isEn, $enMap, $categoryLabels): array {
            $article['categoryLabel'] = $categoryLabels[$article['category']] ?? $article['categoryLabel'];

            if ($isEn && is_array($enMap) && isset($enMap[$article['id']])) {
                $article = array_merge($article, $enMap[$article['id']]);
            }

            return $article;
        }, $articles);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function rawArticles(): array
    {
        return [
            [
                'id' => 'allprint-indonesia-2026',
                'category' => 'pameran',
                'categoryLabel' => 'Pameran',
                'date' => '18 Oktober 2026',
                'readTime' => '3 menit baca',
                'meta' => 'JIExpo Kemayoran, Jakarta',
                'image' => 'images/company3.png',
                'imagePosition' => 'object-center',
                'title' => 'PT. Eka Maju Mesinindo Hadir di Pameran AllPrint & AllPack Indonesia',
                'excerpt' => 'Kunjungi booth kami untuk menyaksikan demonstrasi langsung mesin die-cutting otomatis, folder gluer, serta konsultasi pengadaan mesin bersama tim teknis kami.',
                'highlights' => [
                    'Live demo unit mesin die-cutting & folder gluer berkecepatan tinggi',
                    'Uji coba sampel material karton dan kemasan langsung di lokasi',
                    'Konsultasi efisiensi lini produksi & simulasi program solusi leasing',
                ],
                'content' => [
                    'PT. Eka Maju Mesinindo kembali berpartisipasi dalam pameran industri percetakan dan pengemasan terbesar di Indonesia di JIExpo Kemayoran, Jakarta. Pada kesempatan ini, kami menampilkan unit operasional langsung dari lini mesin grafika, dus karton, dan pengemasan berkecepatan tinggi.',
                    'Pengunjung dan pelanggan dapat melihat performa aktual mesin, membawa sampel material produksi untuk uji coba singkat, serta berdiskusi langsung dengan tim penjualan dan teknisi senior kami mengenai efisiensi lini produksi dan opsi solusi pembiayaan.',
                    'Kami mengundang seluruh mitra industri dari seluruh Indonesia untuk hadir di booth PT. Eka Maju Mesinindo dan mendapatkan penawaran harga khusus selama periode pameran berlangsung.',
                ],
                'ctaLabel' => 'Jadwalkan Kunjungan Booth',
                'ctaUrl' => '/contact',
            ],
            [
                'id' => 'mesin-baru-aem-1080q',
                'category' => 'mesin-baru',
                'categoryLabel' => 'Mesin',
                'date' => '05 November 2026',
                'readTime' => '4 menit baca',
                'meta' => 'Divisi Grafika & Karton',
                'image' => 'images/product/mesin1.png',
                'imagePosition' => 'object-contain bg-white p-4',
                'title' => 'Rilis Unit Terbaru: Automatic Die Cutting With Waste Clearance AEM-1080Q',
                'excerpt' => 'Generasi terbaru mesin pond otomatis berkecepatan tinggi dengan sistem stripping limbah terintegrasi untuk meningkatkan presisi dan output pabrik kemasan.',
                'highlights' => [
                    'Sistem registrasi servo presisi tinggi untuk karton lipat',
                    'Mekanisme pembersihan limbah (stripping) otomatis terintegrasi',
                    'Didukung garansi resmi & ketersediaan suku cadang Jakarta & Jawa Timur',
                ],
                'content' => [
                    'Menjawab kebutuhan industri kemasan karton lipat akan kecepatan tinggi dan minim downtime, PT. Eka Maju Mesinindo menghadirkan unit terbaru AEM-1080Q Automatic Die Cutting With Waste Clearance.',
                    'Dilengkapi sistem registrasi servo presisi tinggi, mekanisme pembersihan limbah otomatis (stripping), serta panel kontrol layar sentuh yang intuitif, mesin ini mampu memangkas waktu set-up secara signifikan.',
                    'Setiap pembelian unit dilengkapi layanan instalasi, pelatihan operator di pabrik pelanggan, serta dukungan penuh tim teknisi kami di Jakarta dan Cabang Jawa Timur.',
                ],
                'ctaLabel' => 'Minta Penawaran AEM-1080Q',
                'ctaUrl' => '/contact?kode=AEM-1080Q',
            ],
            [
                'id' => 'ekspansi-gudang-sirie-sidoarjo',
                'category' => 'perusahaan',
                'categoryLabel' => 'Information',
                'date' => '22 September 2026',
                'readTime' => '3 menit baca',
                'meta' => 'Layanan Pelanggan Nasional',
                'image' => 'images/company1.png',
                'imagePosition' => 'object-center',
                'title' => 'Optimalisasi Layanan Purna Jual & Gudang Cabang Jawa Timur di SIRIE Sidoarjo',
                'excerpt' => 'Mempercepat pengiriman suku cadang dan respons tim teknisi bagi pelanggan industri manufaktur di wilayah Jawa Timur dan Indonesia bagian Timur.',
                'highlights' => [
                    'Lokasi strategis di Pergudangan SIRIE Nomor F8, Sidoarjo',
                    'Pengiriman suku cadang lebih cepat untuk Jawa Timur & Indonesia Timur',
                    'Standar manajemen mutu ISO 9001:2015 yang konsisten secara nasional',
                ],
                'content' => [
                    'Sebagai wujud komitmen pelayanan sejak 1982 dengan standar manajemen mutu ISO 9001:2015, PT. Eka Maju Mesinindo terus memperkuat fasilitas cabang dan gudang di kawasan Pergudangan SIRIE, Sidoarjo, Jawa Timur.',
                    'Dengan fasilitas gudang utama seluas 5.000 m² di Jakarta serta dukungan cabang Jawa Timur dan agen resmi nasional, pelanggan kini mendapatkan waktu respons teknisi yang lebih cepat, stok unit siap kirim, serta ketersediaan suku cadang asli yang terjamin.',
                    'Pelanggan di wilayah Jawa Timur juga dapat menghubungi saluran WhatsApp Bantuan Teknis kami secara langsung untuk penjadwalan kunjungan teknisi maupun konsultasi perawatan berkala.',
                ],
                'ctaLabel' => 'Hubungi Bantuan Teknis',
                'ctaUrl' => '/contact',
            ],
            [
                'id' => 'mesin-baru-plastik-injeksi-servo',
                'category' => 'mesin-baru',
                'categoryLabel' => 'Mesin',
                'date' => '12 November 2026',
                'readTime' => '4 menit baca',
                'meta' => 'Divisi Mesin Plastik',
                'image' => 'images/product/mesin6.png',
                'imagePosition' => 'object-contain bg-white p-4',
                'title' => 'Hadir Seri Mesin Injeksi Plastik Hemat Energi Berbasis Servo Motor',
                'excerpt' => 'Teknologi pompa servo terbaru yang membantu pabrik plastik menekan konsumsi listrik hingga 40% dengan kestabilan siklus cetak yang lebih presisi.',
                'highlights' => [
                    'Efisiensi konsumsi listrik hingga 40% dibanding sistem hidrolik konvensional',
                    'Kestabilan tekanan & presisi siklus cetak untuk produk plastik industri',
                    'Kompatibel dengan robot take-out dan peralatan bantu (auxiliary equipment)',
                ],
                'content' => [
                    'Efisiensi energi menjadi faktor krusial dalam operasional pabrik plastik modern. PT. Eka Maju Mesinindo kini menyediakan seri mesin injeksi plastik terbaru dengan penggerak servo motor presisi tinggi.',
                    'Selain menekan konsumsi daya listrik secara signifikan dibanding sistem hidrolik konvensional, seri terbaru ini menawarkan tingkat kebisingan lebih rendah, respons tekanan cepat, serta kemudahan integrasi dengan robot take-out dan peralatan bantu (auxiliary equipment).',
                    'Tim konsultan kami siap membantu menghitung kebutuhan tonase dan spesifikasi mold agar investasi mesin sesuai dengan target kapasitas produksi pabrik Anda.',
                ],
                'ctaLabel' => 'Konsultasi Spesifikasi Mesin',
                'ctaUrl' => '/contact',
            ],
            [
                'id' => 'penghargaan-partner-distribusi-eksklusif',
                'category' => 'perusahaan',
                'categoryLabel' => 'Information',
                'date' => '03 Agustus 2026',
                'readTime' => '3 menit baca',
                'meta' => 'Kemitraan Global',
                'image' => 'images/company2.png',
                'imagePosition' => 'object-top',
                'title' => 'Kepercayaan Distributor Eksklusif dari Mitra Manufaktur Internasional',
                'excerpt' => 'PT. Eka Maju Mesinindo kembali menerima penghargaan sebagai mitra distributor resmi terbaik untuk pasar Indonesia dari produsen mesin terkemuka.',
                'highlights' => [
                    'Lebih dari 30.000 instalasi mesin sukses di seluruh Indonesia',
                    'Jaringan prinsipal resmi dari Tiongkok, Hong Kong, Taiwan, dan India',
                    'Jaminan unit orisinal & dukungan pelatihan langsung berstandar pabrik',
                ],
                'content' => [
                    'Berbekal rekam jejak lebih dari 30.000 instalasi mesin di seluruh Indonesia, PT. Eka Maju Mesinindo kembali mendapat apresiasi dari mitra prinsipal internasional atas dedikasi dalam pemasaran dan layanan purna jual.',
                    'Kepercayaan ini memastikan pelanggan kami selalu memperoleh unit mesin orisinal, pembaruan teknologi terkini dari Tiongkok, Hong Kong, Taiwan, dan India, serta dukungan pelatihan operator langsung sesuai standar pabrik.',
                    'Berlandaskan etika bisnis yang kuat, kami terus membuka peluang kemitraan strategis guna menghadirkan teknologi manufaktur terbaik bagi pasar Indonesia.',
                ],
                'ctaLabel' => 'Lihat Profil Perusahaan',
                'ctaUrl' => '/profil-perusahaan',
            ],
            [
                'id' => 'open-house-demo-mesin-packaging',
                'category' => 'pameran',
                'categoryLabel' => 'Pameran',
                'date' => '29 November 2026',
                'readTime' => '3 menit baca',
                'meta' => 'Workshop Jakarta Utara',
                'image' => 'images/company4.png',
                'imagePosition' => 'object-top',
                'title' => 'Customer Gathering & Live Demo Mesin Pengemas & Grafika di Jakarta',
                'excerpt' => 'Sesi konsultasi khusus pelanggan untuk melihat alur kerja mesin semi-otomatis hingga full-otomatis dan penawaran promo khusus akhir tahun.',
                'highlights' => [
                    'Demonstrasi mesin skala manual, semi-otomatis, hingga full-otomatis',
                    'Sesi konsultasi one-on-one bersama tim penjualan dan teknisi',
                    'Penawaran promo & simulasi solusi pembiayaan khusus peserta',
                ],
                'content' => [
                    'PT. Eka Maju Mesinindo mengundang para pelaku industri percetakan, makanan-minuman, farmasi, dan kemasan karton untuk menghadiri sesi Customer Gathering & Live Demo di fasilitas kami di Jakarta.',
                    'Dalam kegiatan ini, tim kami membantu menganalisis kebutuhan kapasitas produksi setiap perusahaan—mulai dari skala UMKM hingga industri besar—serta menyediakan simulasi program solusi leasing yang fleksibel.',
                    'Segera daftarkan kehadiran tim Anda melalui halaman Contact untuk mendapatkan jadwal sesi demo privat sesuai lini produk yang Anda butuhkan.',
                ],
                'ctaLabel' => 'Daftar Sesi Konsultasi',
                'ctaUrl' => '/contact',
            ],
            [
                'id' => 'mesin-folder-gluer-kecepatan-tinggi',
                'category' => 'mesin-baru',
                'categoryLabel' => 'Mesin',
                'date' => '02 Desember 2026',
                'readTime' => '3 menit baca',
                'meta' => 'Divisi Dus Karton',
                'image' => 'images/product/mesin2.png',
                'imagePosition' => 'object-contain bg-white p-4',
                'title' => 'Peluncuran Automatic Folder Gluer Series untuk Produksi Kotak Kemasan Presisi',
                'excerpt' => 'Solusi pelipatan dan pengeleman dus karton berkecepatan tinggi dengan akurasi lipatan konsisten untuk industri makanan, farmasi, dan kosmetik.',
                'highlights' => [
                    'Mendukung straight-line, crash-lock bottom, dan 4/6-corner box',
                    'Sistem pengeleman otomatis yang bersih dan hemat lem',
                    'Perubahan ukuran kotak cepat dengan memori pengaturan digital',
                ],
                'content' => [
                    'Untuk membantu pabrik kemasan karton meningkatkan kapasitas produksi harian tanpa mengorbankan kerapian lipatan, PT. Eka Maju Mesinindo menghadirkan lini Automatic Folder Gluer terbaru.',
                    'Mesin ini dirancang untuk menangani berbagai model dus—mulai dari straight-line, lock-bottom, hingga kemasan khusus—dengan stabilitas belt berkecepatan tinggi dan sistem pengeleman yang presisi.',
                    'Hubungi tim penjualan kami untuk mendapatkan katalog spesifikasi lengkap serta penjadwalan uji coba sampel karton Anda.',
                ],
                'ctaLabel' => 'Minta Spesifikasi Folder Gluer',
                'ctaUrl' => '/contact',
            ],
            [
                'id' => 'pameran-surabaya-printing-packaging-expo',
                'category' => 'pameran',
                'categoryLabel' => 'Pameran',
                'date' => '14 Juli 2026',
                'readTime' => '3 menit baca',
                'meta' => 'Grand City Convex, Surabaya',
                'image' => 'images/carousel7.png',
                'imagePosition' => 'object-center',
                'title' => 'Partisipasi PT. Eka Maju Mesinindo di Surabaya Printing & Packaging Expo',
                'excerpt' => 'Menghadirkan solusi permesinan grafika dan pengemasan terkini lebih dekat bagi pelaku industri di Jawa Timur dan kawasan Indonesia Timur.',
                'highlights' => [
                    'Didukung langsung oleh tim Cabang Jawa Timur (SIRIE Sidoarjo)',
                    'Konsultasi pembiayaan leasing dan paket upgrade lini produksi',
                    'Promo khusus suku cadang dan perawatan berkala bagi pengunjung',
                ],
                'content' => [
                    'Melanjutkan komitmen mendekatkan teknologi permesinan terbaik ke daerah, PT. Eka Maju Mesinindo turut ambil bagian dalam Surabaya Printing & Packaging Expo di Grand City Convex.',
                    'Bersama tim Cabang Jawa Timur, kami memperkenalkan berbagai inovasi mesin laminasi, potong kertas, hingga mesin kemasan otomatis yang telah dipercaya ribuan pabrik di Indonesia.',
                    'Terima kasih kepada seluruh mitra dan pelanggan yang telah berkunjung dan berdiskusi bersama tim kami selama pameran berlangsung.',
                ],
                'ctaLabel' => 'Hubungi Tim Penjualan',
                'ctaUrl' => '/contact',
            ],
            [
                'id' => 'program-pelatihan-operator-iso-9001',
                'category' => 'perusahaan',
                'categoryLabel' => 'Information',
                'date' => '19 Juni 2026',
                'readTime' => '3 menit baca',
                'meta' => 'Divisi Bantuan Teknis',
                'image' => 'images/company1.png',
                'imagePosition' => 'object-center',
                'title' => 'Program Pelatihan Operator & Preventive Maintenance Berstandar ISO 9001:2015',
                'excerpt' => 'Tips dan jadwal program pelatihan teknis rutin agar umur pakai mesin industri lebih panjang serta meminimalkan risiko downtime pabrik.',
                'highlights' => [
                    'Pelatihan operasional & keselamatan kerja untuk operator pabrik',
                    'Panduan inspeksi harian dan jadwal perawatan preventif berkala',
                    'Akses prioritas konsultasi cepat lewat WhatsApp Bantuan Teknis',
                ],
                'content' => [
                    'Performa mesin yang optimal tidak hanya ditentukan oleh kualitas unit, tetapi juga oleh keterampilan operator dan kedisiplinan perawatan berkala.',
                    'Melalui tim teknisi berpengalaman kami, PT. Eka Maju Mesinindo menyediakan program pelatihan operator serta layanan preventive maintenance yang terstruktur sesuai standar mutu ISO 9001:2015.',
                    'Pelanggan dapat menjadwalkan kunjungan teknisi maupun konsultasi teknis kapan saja melalui saluran resmi Bantuan Teknis di halaman Contact.',
                ],
                'ctaLabel' => 'Jadwalkan Bantuan Teknis',
                'ctaUrl' => '/contact',
            ],
            [
                'id' => 'mesin-laminasi-thermal-otomatis-gmb',
                'category' => 'mesin-baru',
                'categoryLabel' => 'Mesin',
                'date' => '25 Mei 2026',
                'readTime' => '4 menit baca',
                'meta' => 'Divisi Mesin Grafika',
                'image' => 'images/product/mesin3.png',
                'imagePosition' => 'object-contain bg-white p-4',
                'title' => 'Teknologi Thermal Laminating Otomatis untuk Finishing Kemasan Premium',
                'excerpt' => 'Hasil laminasi glossy, matte, dan soft-touch yang lebih rata dan cepat dengan kontrol suhu roller presisi tinggi.',
                'highlights' => [
                    'Pemanasan roller cepat dengan distribusi panas yang sangat merata',
                    'Sistem pemotong lembaran (sheeter) otomatis berpresisi tinggi',
                    'Cocok untuk kemasan premium, buku, kalender, dan label komersial',
                ],
                'content' => [
                    'Kualitas finishing sangat menentukan daya tarik produk kemasan di rak ritel. PT. Eka Maju Mesinindo menghadirkan seri mesin Thermal Laminating otomatis dengan stabilitas suhu dan tekanan roller yang unggul.',
                    'Dilengkapi auto-feeder kecepatan tinggi dan pemisah lembaran otomatis, unit ini membantu perusahaan percetakan memenuhi tenggat pesanan besar secara efisien dengan tingkat reject minimal.',
                    'Konsultasikan kebutuhan lebar kerja dan gramatur kertas Anda bersama tim sales kami untuk rekomendasi tipe paling tepat.',
                ],
                'ctaLabel' => 'Minta Penawaran Laminator',
                'ctaUrl' => '/contact',
            ],
            [
                'id' => 'pameran-indoplas-plastics-machinery',
                'category' => 'pameran',
                'categoryLabel' => 'Pameran',
                'date' => '10 April 2026',
                'readTime' => '3 menit baca',
                'meta' => 'JIExpo Kemayoran, Jakarta',
                'image' => 'images/carousel8.png',
                'imagePosition' => 'object-center',
                'title' => 'Sorotan Teknologi Otomasi Plastik di Pameran Indoplas Jakarta',
                'excerpt' => 'Memperkenalkan integrasi mesin injeksi servo, robot lengan otomatis, dan sistem chiller hemat energi untuk pabrik plastik modern.',
                'highlights' => [
                    'Integrasi penuh mesin injeksi plastik dengan robot otomasi',
                    'Demonstrasi penghematan energi dan stabilitas cycle time',
                    'Diskusi langsung bersama perwakilan prinsipal internasional',
                ],
                'content' => [
                    'Pada ajang Indoplas di Jakarta, PT. Eka Maju Mesinindo memamerkan ekosistem lengkap otomasi pabrik plastik mulai dari mesin injeksi plastik servo hingga peralatan bantu (auxiliary equipment) seperti auto-loader, hopper dryer, dan robot take-out.',
                    'Solusi terintegrasi ini dirancang untuk membantu pelaku manufaktur plastik meningkatkan konsistensi produk sekaligus menekan biaya operasional tenaga kerja dan energi listrik.',
                    'Bagi Anda yang belum sempat hadir, tim kami siap mempresentasikan katalog dan studi kasus efisiensi energi langsung ke pabrik Anda.',
                ],
                'ctaLabel' => 'Konsultasi Otomasi Plastik',
                'ctaUrl' => '/contact',
            ],
            [
                'id' => 'solusi-pembiayaan-leasing-fleksibel-2026',
                'category' => 'perusahaan',
                'categoryLabel' => 'Information',
                'date' => '08 Maret 2026',
                'readTime' => '3 menit baca',
                'meta' => 'Solusi Pembiayaan',
                'image' => 'images/company4.png',
                'imagePosition' => 'object-top',
                'title' => 'Kemudahan Ekspansi Pabrik Melalui Program Solusi Pembiayaan & Leasing',
                'excerpt' => 'PT. Eka Maju Mesinindo bekerja sama dengan lembaga pembiayaan terpercaya untuk membantu pelanggan melakukan peremajaan mesin secara fleksibel.',
                'highlights' => [
                    'Skema cicilan & tenor fleksibel sesuai arus kas perusahaan',
                    'Proses pendampingan dokumen yang cepat dan transparan',
                    'Berlaku untuk pengadaan mesin grafika, pengemas, karton, dan plastik',
                ],
                'content' => [
                    'Memahami pentingnya menjaga kelancaran arus kas saat melakukan ekspansi atau peremajaan mesin produksi, PT. Eka Maju Mesinindo menghadirkan fasilitas pendampingan Solusi Pembiayaan & Leasing bagi para pelanggan.',
                    'Melalui kerja sama dengan berbagai mitra leasing nasional terkemuka, pelanggan dapat memilih skema uang muka dan tenor cicilan yang paling sesuai dengan proyeksi produksi perusahaan.',
                    'Ajukan permintaan penawaran dengan mencentang opsi Solusi Pembiayaan pada halaman Contact untuk mendapatkan simulasi dari tim kami.',
                ],
                'ctaLabel' => 'Ajukan Solusi Pembiayaan',
                'ctaUrl' => '/contact',
            ],
        ];
    }
}
