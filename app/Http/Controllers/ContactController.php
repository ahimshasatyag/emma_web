<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    /**
     * Tampilkan halaman Contact PT. Eka Maju Mesinindo.
     */
    public function index(): View
    {
        $seo = [
            'title' => __('pages.contact.title') . ' — PT. Eka Maju Mesinindo',
            'description' => __('pages.contact.subtitle'),
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home')],
                ['name' => __('pages.contact.title'), 'url' => route('contact')],
            ],
        ];

        $salesContacts = [
            [
                'type' => 'phone',
                'label' => 'Phone',
                'display' => '(021) 6602665 / 6618255',
                'href' => 'tel:0216602665',
                'copy' => '(021) 6602665 / 6618255',
                'external' => false,
            ],
            [
                'type' => 'whatsapp',
                'label' => 'WhatsApp 1',
                'display' => '081110500171',
                'href' => 'https://wa.me/6281110500171',
                'copy' => '081110500171',
                'external' => true,
            ],
            [
                'type' => 'email',
                'label' => 'Email',
                'display' => 'sales-emm@ekamaju.co.id',
                'href' => 'mailto:sales-emm@ekamaju.co.id',
                'copy' => 'sales-emm@ekamaju.co.id',
                'external' => false,
            ],
        ];

        $techSupportContacts = [
            [
                'type' => 'whatsapp',
                'label' => 'WhatsApp 1',
                'display' => '081190078251',
                'href' => 'https://wa.me/6281190078251',
                'copy' => '081190078251',
                'external' => true,
            ],
            [
                'type' => 'whatsapp',
                'label' => 'WhatsApp 2',
                'display' => '08118461366',
                'href' => 'https://wa.me/628118461366',
                'copy' => '08118461366',
                'external' => true,
            ],
            [
                'type' => 'whatsapp',
                'label' => 'WhatsApp 3',
                'display' => '081120253896',
                'href' => 'https://wa.me/6281120253896',
                'copy' => '081120253896',
                'external' => true,
            ],
        ];

        $provinces = [
            'DKI Jakarta' => ['Jakarta Utara', 'Jakarta Barat', 'Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Timur'],
            'Banten' => ['Tangerang', 'Kota Tangerang', 'Tangerang Selatan', 'Serang', 'Cilegon'],
            'Jawa Barat' => ['Bekasi', 'Kota Bekasi', 'Bogor', 'Depok', 'Bandung', 'Karawang', 'Cikarang', 'Cirebon'],
            'Jawa Tengah' => ['Semarang', 'Surakarta (Solo)', 'Kudus', 'Pekalongan', 'Tegal', 'Cilacap'],
            'DI Yogyakarta' => ['Yogyakarta', 'Sleman', 'Bantul'],
            'Jawa Timur' => ['Surabaya', 'Sidoarjo', 'Gresik', 'Malang', 'Pasuruan', 'Mojokerto', 'Kediri'],
            'Bali' => ['Denpasar', 'Badung', 'Gianyar'],
            'Sumatera Utara' => ['Medan', 'Deli Serdang', 'Binjai'],
            'Sumatera Selatan' => ['Palembang', 'Banyuasin'],
            'Riau & Kepulauan Riau' => ['Pekanbaru', 'Batam', 'Tanjung Pinang'],
            'Kalimantan Timur' => ['Balikpapan', 'Samarinda'],
            'Sulawesi Selatan' => ['Makassar', 'Gowa', 'Maros'],
        ];

        $productCode = request()->query('kode', '');

        return view('pages.contact.contact', compact(
            'seo',
            'salesContacts',
            'techSupportContacts',
            'provinces',
            'productCode',
        ));
    }
}

