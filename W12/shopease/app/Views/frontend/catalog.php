<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="bg-light border-bottom py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="fw-bold mb-1">Katalog Produk</h1>
                <p class="text-muted mb-0">
                    Pratinjau katalog dengan data sementara (sebelum integrasi MySQL pada Praktikum 7).
                </p>
            </div>
            <?php if (!empty($keyword)): ?>
                <a href="<?= base_url('catalog') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x-circle me-1"></i> Reset Filter: "<?= esc($keyword) ?>"
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <i class="bi bi-search fs-1 text-muted"></i>
                <h5 class="mt-3 fw-semibold">Produk tidak ditemukan</h5>
                <p class="text-muted small">Coba gunakan kata kunci pencarian lain.</p>
                <a href="<?= base_url('catalog') ?>" class="btn btn-primary btn-sm">Tampilkan Semua</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($products as $p): ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card product-card h-100 border-0 shadow-sm overflow-hidden">
                            <img src="<?= esc($p['image']) ?>" class="card-img-top" alt="<?= esc($p['name']) ?>">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <small class="text-muted"><?= esc($p['category']) ?></small>
                                    <small class="text-warning fw-semibold">
                                        <i class="bi bi-star-fill"></i> <?= esc($p['rating']) ?>
                                    </small>
                                </div>
                                <h5 class="card-title fw-bold mb-1"><?= esc($p['name']) ?></h5>
                                <p class="text-muted small mb-3 flex-grow-1"><?= esc($p['description']) ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="fs-5 fw-bold text-primary">Rp <?= number_format($p['price'], 0, ',', '.') ?></span>
                                    <span class="badge bg-light text-secondary border">Stok: <?= esc($p['stock']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
