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

## Screenshot
* Read
<img width="1440" height="788" alt="Screenshot 2026-12-22 at 18 53 21" src="https://github.com/user-attachments/assets/018a06eb-ce67-4891-ba74-ef7d0ae4851b" />

* Create
<img width="1440" height="788" alt="Screenshot 2026-12-22 at 18 53 38" src="https://github.com/user-attachments/assets/66ffacbc-deaa-43ed-b09c-487629dbc672" />
<img width="1440" height="789" alt="Screenshot 2026-12-22 at 18 54 10" src="https://github.com/user-attachments/assets/75fe0480-9eeb-4dc8-b6b9-d458b203471e" />
<img width="1440" height="789" alt="Screenshot 2026-12-22 at 18 54 21" src="https://github.com/user-attachments/assets/d5bc45a2-5591-48b2-abd9-6263dab7777f" />


* Edit
<img width="1440" height="789" alt="Screenshot 2026-12-22 at 18 55 38" src="https://github.com/user-attachments/assets/f2905524-b347-4b48-8f2d-89aba910efc9" />
<img width="1439" height="788" alt="Screenshot 2026-12-22 at 18 55 45" src="https://github.com/user-attachments/assets/11333c93-96a7-479d-aee1-24fdc2b0ef84" />


* Erase
<img width="1440" height="789" alt="Screenshot 2026-12-22 at 18 56 22" src="https://github.com/user-attachments/assets/1a1dee5d-c09d-437a-9c63-6303f51f24f8" />
<img width="1440" height="789" alt="Screenshot 2026-12-22 at 18 56 36" src="https://github.com/user-attachments/assets/77b1c5bc-80ec-4c97-ade6-bba5545d4eb1" />


* Database
<img width="1440" height="789" alt="Screenshot 2026-12-22 at 22 36 40" src="https://github.com/user-attachments/assets/222e13af-bc3f-4a56-a132-e0c1ee732fb0" />
