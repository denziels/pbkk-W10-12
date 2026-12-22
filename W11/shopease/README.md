# ShopEase – Online Store (Model & Database - W11)

## Identitas Mahasiswa
* **Nama:** Denzel Daniels
* **NRP:** 5025241228
* **Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (Web Framework)
* **Framework:** CodeIgniter 4

## Deskripsi Latihan
Proyek ini merupakan lanjutan dari tugas **W10 (MVC & Routing)** untuk aplikasi toko online **ShopEase**. Pada tahap **W11**, fokus utama latihan adalah penerapan **Model** dan koneksi ke database **MySQL (`db_shopease`)** agar data kategori serta produk ditampilkan langsung dari database (tidak lagi menggunakan array statis di controller).

## Struktur File Utama (W11)
```text
W11/shopease/
├── app/
│   ├── Controllers/
│   │   └── HomeController.php   (mengambil data melalui Model)
│   └── Models/
│       ├── CategoryModel.php    (query kategori & jumlah produk aktif)
│       └── ProductModel.php     (query produk, join kategori, & pencarian)
└── database/
    └── db_shopease.sql          (skema tabel + 3 kategori + 10 produk)
```

## Screenshot
<img width="1440" height="789" alt="Screenshot 2026-12-22 at 18 27 29" src="https://github.com/user-attachments/assets/8a820617-536d-41aa-af40-38c05551f818" />
<img width="1440" height="789" alt="Screenshot 2026-12-22 at 18 27 21" src="https://github.com/user-attachments/assets/2460d3a5-2f02-4ef4-85a1-fe7f42732ce5" />
<img width="1440" height="788" alt="Screenshot 2026-12-22 at 18 27 14" src="https://github.com/user-attachments/assets/66b6c0b6-f53f-498b-801a-02cef04a88ed" />
<img width="1440" height="787" alt="Screenshot 2026-12-22 at 18 27 04" src="https://github.com/user-attachments/assets/172a248f-83f4-4f61-8161-0fbd5c1793b9" />
