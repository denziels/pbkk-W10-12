# ShopEase – Online Store (CRUD Kategori - W13)

## Identitas Mahasiswa
* **Nama:** Denzel Daniels
* **NRP:** 5025241228
* **Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (Web Framework)
* **Framework:** CodeIgniter 4

## Deskripsi Latihan
Proyek ini merupakan lanjutan dari tugas **W10 (MVC & Routing)** dan **W11 (Model & Database)** untuk aplikasi toko online **ShopEase**. Pada tahap **W13**, fokus utama adalah implementasi **CRUD (Create, Read, Update, Delete)** untuk modul **Kategori Produk** menggunakan `CategoryModel`, lengkap dengan:
* Validasi input server-side (`required`, `min_length`, `is_unique`)
* Proteksi **CSRF** pada seluruh form yang mengubah data
* Pembuatan `slug` otomatis menggunakan helper `url_title()`
* Pemeriksaan relasi foreign key sebelum menghapus kategori (kategori yang masih digunakan oleh produk tidak bisa dihapus)
* Flash message sukses/gagal dengan Bootstrap 5

## Struktur File Baru/Diubah (W13)
```text
W13/shopease/
└── app/
    ├── Config/
    │   └── Routes.php                    (route group /admin/categories)
    ├── Controllers/
    │   └── CategoryController.php        (index, create, store, edit, update, delete)
    └── Views/
        └── admin/
            └── categories/
                ├── index.php             (daftar kategori + aksi edit/hapus)
                ├── create.php            (form tambah kategori)
                └── edit.php              (form edit kategori)
```

## Cara Menjalankan di macOS (MAMP + VS Code)
1. Nyalakan **MySQL Server** di **MAMP** (pastikan database `db_shopease` sudah ada).
2. Pastikan file `.env` di `W13/shopease/` sudah mengarah ke `db_shopease` (port `8889`, username `root`, password `root`).
3. Jalankan server lokal CodeIgniter 4:
   ```bash
   cd ~/pbkk-W10-12/W13/shopease
   php spark serve
   ```
4. Buka halaman CRUD Kategori di browser:
   * Daftar Kategori: `http://localhost:8080/admin/categories`
   * Tambah Kategori: `http://localhost:8080/admin/categories/create`
