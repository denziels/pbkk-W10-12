<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero / Banner Promosi -->
<section class="hero-section text-white py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-light text-primary fw-semibold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-stars me-1"></i> Promo Spesial Minggu Ini
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    Belanja Kebutuhan Harian Lebih Mudah di <span class="text-warning">ShopEase</span>
                </h1>
                <p class="lead opacity-75 mb-4">
                    Temukan produk elektronik, fashion, dan aksesoris pilihan dengan harga terbaik serta pengalaman transaksi yang aman.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= base_url('catalog') ?>" class="btn btn-warning btn-lg fw-semibold px-4">
                        <i class="bi bi-grid me-2"></i>Lihat Katalog
                    </a>
                    <a href="<?= base_url('about') ?>" class="btn btn-outline-light btn-lg px-4">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <div class="hero-card bg-white text-dark rounded-4 shadow-lg p-4 text-start">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-primary-subtle text-primary">Produk Pilihan</span>
                        <span class="text-warning small"><i class="bi bi-star-fill"></i> 4.9</span>
                    </div>
                    <img src="https://placehold.co/600x360/eef2ff/312e81?text=ShopEase+Store" alt="ShopEase Promo" class="img-fluid rounded-3 mb-3">
                    <h5 class="fw-bold mb-1">Wireless Headphone Pro</h5>
                    <p class="text-muted small mb-2">Stok tersedia &bull; Pengiriman cepat</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fs-5 fw-bold text-primary">Rp 299.000</span>
                        <a href="<?= base_url('catalog') ?>" class="btn btn-primary btn-sm px-3">Jelajahi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan Singkat -->
<section class="py-4 bg-light border-bottom">
    <div class="container">
        <div class="row g-3 text-center text-md-start">
            <div class="col-6 col-lg-3">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3">
                    <i class="bi bi-truck fs-2 text-primary"></i>
                    <div>
                        <div class="fw-semibold small">Gratis Ongkir</div>
                        <div class="text-muted extra-small">Syarat &amp; ketentuan berlaku</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3">
                    <i class="bi bi-shield-check fs-2 text-primary"></i>
                    <div>
                        <div class="fw-semibold small">Transaksi Aman</div>
                        <div class="text-muted extra-small">Verifikasi pembayaran jelas</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3">
                    <i class="bi bi-patch-check fs-2 text-primary"></i>
                    <div>
                        <div class="fw-semibold small">Produk Terkurasi</div>
                        <div class="text-muted extra-small">Kualitas terjamin</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3">
                    <i class="bi bi-headset fs-2 text-primary"></i>
                    <div>
                        <div class="fw-semibold small">Layanan Cepat</div>
                        <div class="text-muted extra-small">Siap membantu Anda</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kategori Produk -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-1">Kategori Produk</h2>
                <p class="text-muted mb-0">Pilih kategori sesuai kebutuhan Anda</p>
            </div>
            <a href="<?= base_url('catalog') ?>" class="text-decoration-none fw-semibold">
                Semua Produk <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-4">
            <?php foreach ($categories as $cat): ?>
                <div class="col-md-4">
                    <a href="<?= base_url('catalog?q=' . urlencode($cat['name'])) ?>" class="text-decoration-none text-dark">
                        <div class="card category-card h-100 border-0 shadow-sm p-3">
                            <div class="card-body d-flex align-items-start gap-3">
                                <div class="category-icon bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0">
                                    <i class="bi <?= esc($cat['icon']) ?> fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1"><?= esc($cat['name']) ?></h5>
                                    <p class="text-muted small mb-2"><?= esc($cat['description']) ?></p>
                                    <span class="badge bg-light text-dark border"><?= esc($cat['count']) ?> Produk</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk Unggulan -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <h2 class="fw-bold mb-1">Produk Unggulan</h2>
                <p class="text-muted mb-0">Rekomendasi terbaik minggu ini dari ShopEase</p>
            </div>
            <a href="<?= base_url('catalog') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredProducts as $p): ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="card product-card h-100 border-0 shadow-sm overflow-hidden">
                        <div class="position-relative">
                            <img src="<?= esc($p['image']) ?>" class="card-img-top" alt="<?= esc($p['name']) ?>">
                            <span class="badge <?= $p['badge'] === 'Terlaris' ? 'bg-danger' : 'bg-success' ?> position-absolute top-0 start-0 m-2">
                                <?= esc($p['badge']) ?>
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted"><?= esc($p['category']) ?></small>
                                <small class="text-warning fw-semibold">
                                    <i class="bi bi-star-fill"></i> <?= esc($p['rating']) ?>
                                </small>
                            </div>
                            <h6 class="card-title fw-bold mb-1"><?= esc($p['name']) ?></h6>
                            <p class="text-muted small mb-3 flex-grow-1"><?= esc($p['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="fw-bold text-primary">Rp <?= number_format($p['price'], 0, ',', '.') ?></span>
                                <span class="badge bg-light text-secondary border">Stok: <?= esc($p['stock']) ?></span>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 pt-0 pb-3">
                            <a href="<?= base_url('catalog?q=' . urlencode($p['name'])) ?>" class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-eye me-1"></i> Detail Produk
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk Terlaris & Terbaru -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <h4 class="fw-bold mb-3"><i class="bi bi-fire text-danger me-2"></i>Produk Terlaris</h4>
                <div class="vstack gap-3">
                    <?php foreach ($bestSellers as $item): ?>
                        <div class="card border-0 shadow-sm">
                            <div class="card-body d-flex align-items-center gap-3">
                                <img src="<?= esc($item['image']) ?>" alt="<?= esc($item['name']) ?>" class="mini-thumb rounded-2">
                                <div class="flex-grow-1">
                                    <div class="fw-bold"><?= esc($item['name']) ?></div>
                                    <div class="text-muted small"><?= esc($item['category']) ?></div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-primary">Rp <?= number_format($item['price'], 0, ',', '.') ?></div>
                                    <small class="text-warning"><i class="bi bi-star-fill"></i> <?= esc($item['rating']) ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-6">
                <h4 class="fw-bold mb-3"><i class="bi bi-clock-history text-success me-2"></i>Produk Terbaru</h4>
                <div class="vstack gap-3">
                    <?php foreach ($latestProducts as $item): ?>
                        <div class="card border-0 shadow-sm">
                            <div class="card-body d-flex align-items-center gap-3">
                                <img src="<?= esc($item['image']) ?>" alt="<?= esc($item['name']) ?>" class="mini-thumb rounded-2">
                                <div class="flex-grow-1">
                                    <div class="fw-bold"><?= esc($item['name']) ?></div>
                                    <div class="text-muted small"><?= esc($item['category']) ?></div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-primary">Rp <?= number_format($item['price'], 0, ',', '.') ?></div>
                                    <small class="text-muted">Stok: <?= esc($item['stock']) ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="container my-4">
    <div class="cta-banner rounded-4 p-4 p-md-5 text-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h3 class="fw-bold mb-1">Siap Mulai Belanja?</h3>
            <p class="mb-0 opacity-75">Jelajahi koleksi lengkap kami atau hubungi tim ShopEase untuk informasi lebih lanjut.</p>
        </div>
        <div class="d-flex gap-2 flex-shrink-0">
            <a href="<?= base_url('catalog') ?>" class="btn btn-light fw-semibold px-4">Buka Katalog</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline-light px-4">Hubungi Kami</a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
