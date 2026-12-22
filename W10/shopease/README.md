# ShopEase – Online Store (Landing Page, MVC & Routing)

## Identitas Mahasiswa
- **Nama:** Denzel Daniels
- **NRP:** 5025241228
- **Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (Web Framework)
- **Framework:** CodeIgniter 4

---

## Deskripsi Latihan
Proyek ini merupakan implementasi **Praktikum 3: Routing, Controller, dan View** pada studi kasus aplikasi toko online **ShopEase** menggunakan **CodeIgniter 4**.

Fokus utama latihan ini adalah menerapkan arsitektur **Model-View-Controller (MVC)** dan mekanisme **Routing** untuk membangun halaman antarmuka pelanggan (Landing Page) yang responsif dengan Bootstrap 5.

### Fitur yang Diimplementasikan
- **Landing Page (`/` atau `/home`):** Menampilkan hero banner promosi, keunggulan toko, kategori produk, produk unggulan, produk terlaris & terbaru, serta bagian call-to-action (CTA).
- **Halaman Tentang Kami (`/about`):** Menampilkan profil singkat aplikasi ShopEase.
- **Halaman Kontak (`/contact`):** Menampilkan informasi kontak dan formulir pesan dengan validasi server-side, flash message, serta proteksi CSRF (`csrf_field()`).
- **Pratinjau Katalog (`/catalog`):** Menampilkan daftar produk sementara lengkap dengan fitur pencarian menggunakan query parameter (`?q=...`).

---

## Struktur Folder Proyek

```text
shopease/
├── app/
│   ├── Config/
│   │   └── Routes.php              # Konfigurasi routing URL ke HomeController
│   ├── Controllers/
│   │   └── HomeController.php      # Controller utama (landing page, about, contact, catalog)
│   └── Views/
│       ├── layouts/
│       │   └── main.php            # Master layout Bootstrap 5 (navbar & footer)
│       └── frontend/
│           ├── home.php            # Tampilan Landing Page ShopEase
│           ├── about.php           # Tampilan halaman Tentang Kami
│           ├── contact.php         # Tampilan halaman Kontak + form
│           └── catalog.php         # Tampilan pratinjau katalog & pencarian
├── public/
│   └── css/
│       └── style.css               # Styling kustom tambahan
└── README.md                       # Dokumentasi proyek
```

---

## Daftar Route

| Method | URL | Controller / Method | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `HomeController::index` | Halaman utama (Landing Page) |
| `GET` | `/home` | `HomeController::index` | Alias halaman utama |
| `GET` | `/about` | `HomeController::about` | Halaman Tentang Kami |
| `GET` | `/contact` | `HomeController::contact` | Halaman Kontak |
| `POST` | `/contact/send` | `HomeController::sendContact` | Proses validasi kirim pesan kontak |
| `GET` | `/catalog` | `HomeController::catalog` | Pratinjau katalog & pencarian produk |

---

## Cara Menjalankan di macOS (VS Code)

1. Buka folder project `shopease` di **Visual Studio Code**.
2. Buka terminal di VS Code (`Ctrl + ` `), lalu jalankan server lokal CodeIgniter 4:
   ```bash
   php spark serve
   ```
3. Buka browser dan akses alamat berikut:
   - **Landing Page:** `http://localhost:8080/`
   - **Tentang Kami:** `http://localhost:8080/about`
   - **Kontak:** `http://localhost:8080/contact`
   - **Katalog:** `http://localhost:8080/catalog`

## Screenshot
<img width="1440" height="787" alt="Screenshot 2026-12-22 at 18 10 23" src="https://github.com/user-attachments/assets/c13d126a-6d7d-4b7f-b59d-8535d877e970" />
<img width="1440" height="788" alt="Screenshot 2026-12-22 at 18 10 42" src="https://github.com/user-attachments/assets/4044b7b9-4695-495c-a1a1-1a81cf9c7d08" />
<img width="1440" height="787" alt="Screenshot 2026-12-22 at 18 11 07" src="https://github.com/user-attachments/assets/f0be70ed-f9c6-4e25-8106-1e45119ba493" />
<img width="1440" height="788" alt="Screenshot 2026-12-22 at 18 11 21" src="https://github.com/user-attachments/assets/500391ee-a069-48a6-bf2c-e04c80f947f0" />
