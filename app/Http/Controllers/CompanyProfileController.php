<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class CompanyProfileController extends Controller
{
    /**
     * Tampilkan halaman Company Profile PT. Eka Maju Mesinindo dengan animasi logo 3D scroll.
     */
    public function index(): View
    {
        $seo = [
            'title' => 'Company Profile — PT. Eka Maju Mesinindo',
            'description' => 'PT. Eka Maju Mesinindo — Incorporated in 1982, specializing in distribution and after-sales service of graphics, packaging, carton box, and plastic machinery across Indonesia.',
        ];

        $heroPillars = [
            'Perusahaan kami telah berpengalaman melayani Indonesia sejak tahun 1982 di bidang distribusi dan layanan purna jual permesinan.',
            'Kami memiliki tim teknis yang mumpuni dan berpengalaman untuk membantu mengoptimalkan operasi bisnis Anda.',
            'Merupakan perusahaan yang berstandarisasi ISO9001:2015. Menjamin kualitas pelayanan kami.',
        ];

        $chapters = [
            [
                'number' => '01',
                'align' => 'right', // Logo di Kiri (Depan), Teks di Kanan
                'heading' => 'COMPANY PROFILE',
                'text' => 'Incorporated in 1982, PT. EKA MAJU MESININDO specializes in the distribution and after-sales service of graphics, packaging, carton box, and plastic machinery along with auxiliary equipment. With over 36 years of industry experience and more than 30,000 successful installations across Indonesia, we offer complete procurement consultation and technical support. Understanding that every manufacturing business—big or small—has unique efficiency goals, we tailor our supply to fit exact client needs, ranging from manual and semi-automatic to fully automatic machinery.',
            ],
            [
                'number' => '02',
                'align' => 'left', // Teks di Kiri, Logo di Kanan (Depan)
                'heading' => null,
                'text' => "Backed by strong distribution expertise and an extensive sales network, we have established ourselves as a market leader across Indonesia's vast market of over 250 million people. Our infrastructure includes a headquarters and a 5,000 sqm main warehouse and workshop in Jakarta, a branch office and warehouse in East Java, as well as authorized agents nationwide.",
            ],
            [
                'number' => '03',
                'align' => 'right', // Logo di Kiri (Depan), Teks di Kanan
                'heading' => null,
                'text' => "We proudly distribute high-quality machinery from China, Hong Kong, Taiwan, and India, holding exclusive distribution rights for many trusted brands. Guided by strong business ethics as the foundation of lasting partnerships, PT. EKA MAJU MESININDO is always open to collaborating with global companies looking to expand and distribute their products in Southeast Asia's largest market.",
            ],
        ];

        $metrics = [
            [
                'prefix' => 'Since ',
                'target' => 1982,
                'format' => 'year',
                'display' => 'Since 1982',
                'description' => 'More than 30 years serving Indonesia. We are highly experience in our field',
            ],
            [
                'prefix' => '',
                'target' => 16000,
                'format' => 'comma',
                'display' => '16,000',
                'description' => 'Total facility land size in sqm',
            ],
            [
                'prefix' => '',
                'target' => 30000,
                'format' => 'comma',
                'display' => '30,000',
                'description' => 'Number of successful machine installation.',
            ],
        ];

        $gallery = [
            [
                'image' => 'images/company1.png',
                'title' => 'Warehouse & Branch Facility',
                'subtitle' => 'Fasilitas gudang & pusat layanan distribusi nasional',
                'layout' => 'wide-top',
            ],
            [
                'image' => 'images/company2.png',
                'title' => 'Global Brand Partnership',
                'subtitle' => 'Penghargaan distribusi resmi dari mitra manufaktur internasional',
                'layout' => 'square-top',
            ],
            [
                'image' => 'images/company4.png',
                'title' => 'Exhibition & Client Consultation',
                'subtitle' => 'Tim layanan pelanggan PT. Eka Maju Mesinindo pada pameran industri',
                'layout' => 'portrait-bottom',
            ],
            [
                'image' => 'images/company3.png',
                'title' => 'Industrial Machinery Showcase',
                'subtitle' => 'Demonstrasi langsung lini mesin grafika, pengemas, dan karton',
                'layout' => 'wide-bottom',
            ],
        ];

        $coreValues = [
            [
                'number' => '01',
                'title' => 'Customer Solution',
                'text' => 'We believe in providing the best solution to customer. Each customer have their own needs and such we strive to provide the best solution for our customers.',
            ],
            [
                'number' => '02',
                'title' => 'Shared Expertise',
                'text' => 'We use our expertise and knowledge to empower our customer. We like to share knowledge and grow together with our customers.',
            ],
            [
                'number' => '03',
                'title' => 'Integrity & Ethics',
                'text' => 'We integrate honesty, integrity and business ethics into all aspects of our business functioning.',
            ],
        ];

        return view('pages.company.profile', compact('seo', 'heroPillars', 'chapters', 'metrics', 'gallery', 'coreValues'));
    }
}
