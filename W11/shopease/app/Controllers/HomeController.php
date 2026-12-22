<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    protected CategoryModel $categoryModel;
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->productModel  = new ProductModel();
    }

    private function formatForView(array $products): array
    {
        $icons = [
            'Elektronik' => 'bi-laptop',
            'Fashion'    => 'bi-bag',
            'Aksesoris'  => 'bi-watch',
        ];

        foreach ($products as &$item) {
            $item['badge']  = ($item['id'] % 2 === 1) ? 'Terlaris' : 'Baru';
            $item['rating'] = 4.8;
            $item['icon']   = $icons[$item['name']] ?? 'bi-tag';
        }

        return $products;
    }

    public function index(): string
    {
        $categories = $this->formatForView($this->categoryModel->getCategoriesWithCount());
        $products   = $this->formatForView($this->productModel->getActiveProducts());

        $data = [
            'title'            => 'ShopEase Online Store - Belanja Online Mudah dan Aman',
            'active_menu'      => 'home',
            'categories'       => $categories,
            'featuredProducts' => array_slice($products, 0, 4),
            'bestSellers'      => array_slice(array_values(array_filter($products, fn($p) => $p['badge'] === 'Terlaris')), 0, 3),
            'latestProducts'   => array_slice(array_values(array_filter($products, fn($p) => $p['badge'] === 'Baru')), 0, 3),
        ];

        return view('frontend/home', $data);
    }

    public function about(): string
    {
        return view('frontend/about', [
            'title'       => 'Tentang Kami - ShopEase Online Store',
            'active_menu' => 'about',
        ]);
    }

    public function contact(): string
    {
        return view('frontend/contact', [
            'title'       => 'Hubungi Kami - ShopEase Online Store',
            'active_menu' => 'contact',
        ]);
    }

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

    public function catalog(): string
    {
        $keyword  = trim((string) $this->request->getGet('q'));
        $products = $this->formatForView($this->productModel->getActiveProducts($keyword));

        return view('frontend/catalog', [
            'title'       => 'Katalog Produk - ShopEase Online Store',
            'active_menu' => 'catalog',
            'keyword'     => $keyword,
            'categories'  => $this->categoryModel->findAll(),
            'products'    => $products,
        ]);
    }
}
