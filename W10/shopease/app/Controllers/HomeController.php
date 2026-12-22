<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    /**
     * Data contoh sementara sebelum terhubung ke database MySQL (Praktikum 2 & 7).
     */
    private function getCategories(): array
    {
        return [
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'icon' => 'bi-laptop',
                'count' => 12,
                'description' => 'Headphone, smartwatch, dan gadget harian.'
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'icon' => 'bi-bag',
                'count' => 18,
                'description' => 'Sneakers, pakaian casual, dan outfit harian.'
            ],
            [
                'name' => 'Aksesoris',
                'slug' => 'aksesoris',
                'icon' => 'bi-watch',
                'count' => 15,
                'description' => 'Jam tangan, tas, dan pelengkap gaya.'
            ],
        ];
    }

    private function getProducts(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Wireless Headphone Pro',
                'category' => 'Elektronik',
                'price' => 299000,
                'stock' => 20,
                'badge' => 'Terlaris',
                'rating' => 4.9,
                'image' => 'https://placehold.co/600x450/e2e8f0/1e293b?text=Wireless+Headphone',
                'description' => 'Headphone Bluetooth dengan peredam bising dan baterai hingga 24 jam.'
            ],
            [
                'id' => 2,
                'name' => 'Sneakers Casual Urban',
                'category' => 'Fashion',
                'price' => 350000,
                'stock' => 15,
                'badge' => 'Baru',
                'rating' => 4.8,
                'image' => 'https://placehold.co/600x450/dbeafe/1e3a8a?text=Sneakers+Casual',
                'description' => 'Sepatu casual nyaman untuk aktivitas kuliah maupun jalan santai.'
            ],
            [
                'id' => 3,
                'name' => 'Smart Watch Active S2',
                'category' => 'Aksesoris',
                'price' => 450000,
                'stock' => 10,
                'badge' => 'Terlaris',
                'rating' => 4.9,
                'image' => 'https://placehold.co/600x450/ede9fe/4c1d95?text=Smart+Watch',
                'description' => 'Jam tangan digital dengan pemantau detak jantung dan notifikasi.'
            ],
            [
                'id' => 4,
                'name' => 'Backpack Minimalist 20L',
                'category' => 'Aksesoris',
                'price' => 245000,
                'stock' => 12,
                'badge' => 'Baru',
                'rating' => 4.7,
                'image' => 'https://placehold.co/600x450/dcfce7/14532d?text=Backpack+20L',
                'description' => 'Tas punggung tahan cipratan air dengan slot laptop hingga 15 inci.'
            ],
            [
                'id' => 5,
                'name' => 'Mechanical Keyboard Mini',
                'category' => 'Elektronik',
                'price' => 389000,
                'stock' => 8,
                'badge' => 'Terlaris',
                'rating' => 4.8,
                'image' => 'https://placehold.co/600x450/fee2e2/7f1d1d?text=Keyboard+Mini',
                'description' => 'Keyboard mekanikal compact 65% dengan switch responsif.'
            ],
            [
                'id' => 6,
                'name' => 'Jaket Windbreaker Daily',
                'category' => 'Fashion',
                'price' => 275000,
                'stock' => 14,
                'badge' => 'Baru',
                'rating' => 4.6,
                'image' => 'https://placehold.co/600x450/fef3c7/78350f?text=Windbreaker',
                'description' => 'Jaket ringan anti angin untuk aktivitas luar ruangan.'
            ],
        ];
    }

    /**
     * Halaman Utama / Landing Page ShopEase (Route: '/')
     */
    public function index(): string
    {
        $products = $this->getProducts();

        $data = [
            'title'            => 'ShopEase Online Store - Belanja Online Mudah dan Aman',
            'active_menu'      => 'home',
            'categories'       => $this->getCategories(),
            'featuredProducts' => array_slice($products, 0, 4),
            'bestSellers'      => array_values(array_filter($products, fn($p) => $p['badge'] === 'Terlaris')),
            'latestProducts'   => array_values(array_filter($products, fn($p) => $p['badge'] === 'Baru')),
        ];

        return view('frontend/home', $data);
    }

    /**
     * Halaman Tentang Kami (Route: '/about')
     */
    public function about(): string
    {
        $data = [
            'title'       => 'Tentang Kami - ShopEase Online Store',
            'active_menu' => 'about',
        ];

        return view('frontend/about', $data);
    }

    /**
     * Halaman Kontak (Route: '/contact')
     */
    public function contact(): string
    {
        $data = [
            'title'       => 'Hubungi Kami - ShopEase Online Store',
            'active_menu' => 'contact',
        ];

        return view('frontend/contact', $data);
    }

    /**
     * Simulasi pengiriman pesan dari form kontak (Route: POST '/contact/send')
     */
    public function sendContact()
    {
        $rules = [
            'name'    => 'required|min_length[3]',
            'email'   => 'required|valid_email',
            'message' => 'required|min_length[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        return redirect()->to('/contact')
            ->with('success', 'Terima kasih! Pesan Anda berhasil dikirim ke tim ShopEase (simulasi).');
    }

    /**
     * Pratinjau halaman katalog sementara (Route: '/catalog')
     */
    public function catalog(): string
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $products = $this->getProducts();

        if ($keyword !== '') {
            $products = array_values(array_filter(
                $products,
                fn($p) => stripos($p['name'], $keyword) !== false || stripos($p['category'], $keyword) !== false
            ));
        }

        $data = [
            'title'       => 'Katalog Produk - ShopEase Online Store',
            'active_menu' => 'catalog',
            'keyword'     => $keyword,
            'categories'  => $this->getCategories(),
            'products'    => $products,
        ];

        return view('frontend/catalog', $data);
    }
}
