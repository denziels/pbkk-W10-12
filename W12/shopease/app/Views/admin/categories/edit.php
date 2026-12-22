<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="bg-light border-bottom py-4">
    <div class="container">
        <span class="badge bg-warning-subtle text-warning-emphasis mb-1">Admin Panel</span>
        <h1 class="h3 fw-bold mb-0">Edit Kategori</h1>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4">
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger">
                            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i> Validasi gagal:</div>
                            <ul class="mb-0 small">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('admin/categories/update/' . $category['id']) ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                class="form-control"
                                id="name"
                                name="name"
                                value="<?= esc(old('name', $category['name'])) ?>"
                                required
                                minlength="3"
                            >
                            <div class="form-text">Slug saat ini: <code><?= esc($category['slug']) ?></code></div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">Deskripsi</label>
                            <textarea
                                class="form-control"
                                id="description"
                                name="description"
                                rows="4"
                            ><?= esc(old('description', $category['description'])) ?></textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/categories') ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
