<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'category_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
        'status',
    ];
    protected $useTimestamps    = false;

    /**
     * Mengambil produk aktif beserta nama kategori.
     */
    public function getActiveProducts(?string $keyword = null): array
    {
        $builder = $this->select('products.*, categories.name AS category')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active');

        if ($keyword !== null && $keyword !== '') {
            $builder->groupStart()
                ->like('products.name', $keyword)
                ->orLike('categories.name', $keyword)
                ->groupEnd();
        }

        return $builder->orderBy('products.id', 'ASC')->findAll();
    }

    /**
     * Mengambil produk unggulan untuk landing page.
     */
    public function getFeaturedProducts(int $limit = 4): array
    {
        return $this->select('products.*, categories.name AS category')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active')
            ->orderBy('products.id', 'ASC')
            ->findAll($limit);
    }
}
