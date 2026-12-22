<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = ['name', 'slug', 'description'];
    protected $useTimestamps    = false;

    /**
     * Mengambil semua kategori beserta jumlah produk aktif di dalamnya.
     */
    public function getCategoriesWithCount(): array
    {
        return $this->select('categories.*, COUNT(products.id) AS count')
            ->join('products', 'products.category_id = categories.id AND products.status = "active"', 'left')
            ->groupBy('categories.id')
            ->findAll();
    }
}
