<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class CategoryController extends BaseController
{
    protected CategoryModel $categoryModel;
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->productModel  = new ProductModel();
    }

    /**
     * Menampilkan daftar kategori produk (READ).
     */
    public function index(): string
    {
        $data = [
            'title'       => 'Manajemen Kategori - Admin ShopEase',
            'active_menu' => 'admin_categories',
            'categories'  => $this->categoryModel->getCategoriesWithCount(),
        ];

        return view('admin/categories/index', $data);
    }

    /**
     * Menampilkan form tambah kategori.
     */
    public function create(): string
    {
        $data = [
            'title'       => 'Tambah Kategori - Admin ShopEase',
            'active_menu' => 'admin_categories',
        ];

        return view('admin/categories/create', $data);
    }

    /**
     * Menyimpan kategori baru ke database (CREATE).
     */
    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]|is_unique[categories.name]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));

        $this->categoryModel->insert([
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori "' . $name . '" berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit kategori.
     */
    public function edit(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $data = [
            'title'       => 'Edit Kategori - Admin ShopEase',
            'active_menu' => 'admin_categories',
            'category'    => $category,
        ];

        return view('admin/categories/edit', $data);
    }

    /**
     * Memperbarui data kategori di database (UPDATE).
     */
    public function update(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'name'        => "required|min_length[3]|max_length[100]|is_unique[categories.name,id,{$id}]",
            'description' => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));

        $this->categoryModel->update($id, [
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori "' . $name . '" berhasil diperbarui.');
    }

    /**
     * Menghapus kategori dengan memeriksa relasi ke tabel products (DELETE).
     */
    public function delete(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (! $category) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori tidak ditemukan.');
        }

        // Cegah penghapusan jika kategori masih digunakan oleh produk
        $productCount = $this->productModel->where('category_id', $id)->countAllResults();

        if ($productCount > 0) {
            return redirect()->to('/admin/categories')
                ->with('error', 'Kategori "' . $category['name'] . '" tidak dapat dihapus karena masih digunakan oleh ' . $productCount . ' produk.');
        }

        $this->categoryModel->delete($id);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori "' . $category['name'] . '" berhasil dihapus.');
    }
}
