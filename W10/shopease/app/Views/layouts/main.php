<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ShopEase Online Store') ?></title>

    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-primary" href="<?= base_url('/') ?>">
                <span class="brand-icon bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center">
                    <i class="bi bi-bag-check-fill"></i>
                </span>
                <span>ShopEase</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') === 'home' ? 'active fw-semibold text-primary' : '' ?>" href="<?= base_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') === 'catalog' ? 'active fw-semibold text-primary' : '' ?>" href="<?= base_url('catalog') ?>">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') === 'about' ? 'active fw-semibold text-primary' : '' ?>" href="<?= base_url('about') ?>">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($active_menu ?? '') === 'contact' ? 'active fw-semibold text-primary' : '' ?>" href="<?= base_url('contact') ?>">Kontak</a>
                    </li>
                </ul>

                <form class="d-flex me-lg-3 my-2 my-lg-0" action="<?= base_url('catalog') ?>" method="get">
                    <div class="input-group">
                        <input class="form-control form-control-sm" type="search" name="q" placeholder="Cari produk..." value="<?= esc($keyword ?? '') ?>">
                        <button class="btn btn-outline-primary btn-sm" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                    <a href="<?= base_url('catalog') ?>" class="btn btn-light btn-sm position-relative" title="Keranjang">
                        <i class="bi bi-cart3 fs-6"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">0</span>
                    </a>
                    <a href="#" class="btn btn-outline-primary btn-sm px-3" onclick="alert('Fitur login akan dibuat pada Praktikum 6.'); return false;">Masuk</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-bag-check-fill text-primary"></i> ShopEase
                    </h5>
                    <p class="text-secondary small mt-2 mb-0">
                        Platform toko online berbasis CodeIgniter 4 dengan arsitektur Model-View-Controller (MVC).
                        Belanja mudah, cepat, dan aman untuk kebutuhan sehari-hari.
                    </p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-semibold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small footer-links">
                        <li><a href="<?= base_url('/') ?>">Beranda</a></li>
                        <li><a href="<?= base_url('catalog') ?>">Katalog Produk</a></li>
                        <li><a href="<?= base_url('about') ?>">Tentang Kami</a></li>
                        <li><a href="<?= base_url('contact') ?>">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="fw-semibold mb-3">Kategori</h6>
                    <ul class="list-unstyled small footer-links">
                        <li><a href="<?= base_url('catalog?q=Elektronik') ?>">Elektronik</a></li>
                        <li><a href="<?= base_url('catalog?q=Fashion') ?>">Fashion</a></li>
                        <li><a href="<?= base_url('catalog?q=Aksesoris') ?>">Aksesoris</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-semibold mb-3">Kontak</h6>
                    <ul class="list-unstyled small text-secondary mb-0">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Surabaya, Jawa Timur</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i>halo@shopease.local</li>
                        <li><i class="bi bi-telephone me-2"></i>+62 812-3456-7890</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center small text-secondary">
                <span>&copy; <?= date('Y') ?> ShopEase Online Store.</span>
                <span>Praktikum Web Framework &middot; CodeIgniter 4</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
