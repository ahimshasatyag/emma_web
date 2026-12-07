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
            'title' => __('pages.company.seo_title'),
            'description' => __('pages.company.seo_desc'),
            'image' => asset('images/company1.png'),
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home')],
                ['name' => __('site.nav.company'), 'url' => route('company.profile')],
            ],
        ];

        $heroPillars = __('pages.company.hero_pillars');

        $chapters = [
            [
                'number' => '01',
                'align' => 'right',
                'heading' => __('pages.company.chapters.01.heading'),
                'text' => __('pages.company.chapters.01.text'),
            ],
            [
                'number' => '02',
                'align' => 'left',
                'heading' => null,
                'text' => __('pages.company.chapters.02.text'),
            ],
            [
                'number' => '03',
                'align' => 'right',
                'heading' => null,
                'text' => __('pages.company.chapters.03.text'),
            ],
        ];

        $metrics = [
            [
                'prefix' => __('pages.company.metrics.0.prefix'),
                'target' => 1982,
                'format' => 'year',
                'display' => __('pages.company.metrics.0.display'),
                'description' => __('pages.company.metrics.0.desc'),
            ],
            [
                'prefix' => __('pages.company.metrics.1.prefix'),
                'target' => 16000,
                'format' => 'comma',
                'display' => __('pages.company.metrics.1.display'),
                'description' => __('pages.company.metrics.1.desc'),
            ],
            [
                'prefix' => __('pages.company.metrics.2.prefix'),
                'target' => 30000,
                'format' => 'comma',
                'display' => __('pages.company.metrics.2.display'),
                'description' => __('pages.company.metrics.2.desc'),
            ],
        ];

        $gallery = [
            [
                'image' => 'images/company1.png',
                'title' => __('pages.company.gallery.0.title'),
                'subtitle' => __('pages.company.gallery.0.subtitle'),
                'layout' => 'wide-top',
            ],
            [
                'image' => 'images/company2.png',
                'title' => __('pages.company.gallery.1.title'),
                'subtitle' => __('pages.company.gallery.1.subtitle'),
                'layout' => 'square-top',
            ],
            [
                'image' => 'images/company4.png',
                'title' => __('pages.company.gallery.2.title'),
                'subtitle' => __('pages.company.gallery.2.subtitle'),
                'layout' => 'portrait-bottom',
            ],
            [
                'image' => 'images/company3.png',
                'title' => __('pages.company.gallery.3.title'),
                'subtitle' => __('pages.company.gallery.3.subtitle'),
                'layout' => 'wide-bottom',
            ],
        ];

        $coreValues = [
            [
                'number' => '01',
                'title' => 'Customer Solution',
                'text' => __('pages.company.core_values.0'),
            ],
            [
                'number' => '02',
                'title' => 'Shared Expertise',
                'text' => __('pages.company.core_values.1'),
            ],
            [
                'number' => '03',
                'title' => 'Integrity & Ethics',
                'text' => __('pages.company.core_values.2'),
            ],
        ];

        return view('pages.company.profile', compact('seo', 'heroPillars', 'chapters', 'metrics', 'gallery', 'coreValues'));
    }
}
