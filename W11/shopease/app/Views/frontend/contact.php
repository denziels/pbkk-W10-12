<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="bg-light border-bottom py-5">
    <div class="container">
        <h1 class="fw-bold mb-2">Hubungi Kami</h1>
        <p class="text-muted mb-0">Punya pertanyaan seputar produk atau pesanan? Kirim pesan kepada kami.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <h4 class="fw-bold mb-3">Informasi Kontak</h4>
                    <p class="text-muted small mb-4">Tim ShopEase siap membantu Anda pada jam operasional berikut.</p>

                    <div class="d-flex gap-3 mb-3">
                        <i class="bi bi-geo-alt-fill text-primary fs-5"></i>
                        <div>
                            <div class="fw-semibold">Alamat</div>
                            <div class="text-muted small">Jl. Teknik Informatika No. 10, Surabaya</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <i class="bi bi-envelope-fill text-primary fs-5"></i>
                        <div>
                            <div class="fw-semibold">Email</div>
                            <div class="text-muted small">halo@shopease.local</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-3">
                        <i class="bi bi-telephone-fill text-primary fs-5"></i>
                        <div>
                            <div class="fw-semibold">Telepon</div>
                            <div class="text-muted small">+62 812-3456-7890</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <i class="bi bi-clock-fill text-primary fs-5"></i>
                        <div>
                            <div class="fw-semibold">Jam Operasional</div>
                            <div class="text-muted small">Senin &ndash; Sabtu, 08:00 &ndash; 17:00 WIB</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4">
                    <h4 class="fw-bold mb-3">Kirim Pesan</h4>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success">
                            <?= esc(session()->getFlashdata('success')) ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0 small">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('contact/send') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= esc(old('name')) ?>" placeholder="Masukkan nama Anda" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= esc(old('email')) ?>" placeholder="nama@email.com" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label fw-semibold">Pesan</label>
                            <textarea class="form-control" id="message" name="message" rows="4" placeholder="Tulis pesan Anda di sini..." required><?= esc(old('message')) ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send me-1"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
