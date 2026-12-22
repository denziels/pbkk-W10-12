<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="bg-light border-bottom py-5">
    <div class="container">
        <h1 class="fw-bold mb-2">Tentang ShopEase</h1>
        <p class="text-muted mb-0">Mengenal lebih dekat platform toko online berbasis CodeIgniter 4.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-primary-subtle text-primary mb-2">Profil Singkat</span>
                <h2 class="fw-bold mb-3">Solusi Belanja Online yang Terstruktur dan Mudah</h2>
                <p class="text-muted">
                    ShopEase adalah aplikasi e-commerce berbasis web yang dirancang sebagai studi kasus mata kuliah
                    <strong>Pemrograman Berbasis Kerangka Kerja</strong> menggunakan <strong>CodeIgniter 4</strong>.
                    Aplikasi ini menerapkan arsitektur <strong>Model-View-Controller (MVC)</strong> untuk memisahkan logika bisnis, data, dan tampilan secara rapi.
                </p>
                <p class="text-muted mb-0">
                    Melalui ShopEase, pelanggan dapat menjelajahi katalog produk, mengelola keranjang belanja, melakukan checkout,
                    hingga memantau status pesanan dalam satu antarmuka responsif.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card border-0 shadow-sm p-3 text-center">
                            <h3 class="fw-bold text-primary mb-1">MVC</h3>
                            <p class="small text-muted mb-0">Arsitektur Terstruktur</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 shadow-sm p-3 text-center">
                            <h3 class="fw-bold text-primary mb-1">CI4</h3>
                            <p class="small text-muted mb-0">Framework PHP Modern</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 shadow-sm p-3 text-center">
                            <h3 class="fw-bold text-primary mb-1">3+</h3>
                            <p class="small text-muted mb-0">Kategori Utama</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card border-0 shadow-sm p-3 text-center">
                            <h3 class="fw-bold text-primary mb-1">BS5</h3>
                            <p class="small text-muted mb-0">Desain Responsif</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
