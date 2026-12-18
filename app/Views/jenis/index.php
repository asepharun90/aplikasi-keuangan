<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $errors = session()->getFlashdata('errors') ?? [];
    $modalAktif = session()->getFlashdata('modal');
    $editId = session()->getFlashdata('edit_id');
?>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex
                justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="mb-1 fw-bold">Daftar Jenis Transaksi</h5>
            <small class="text-muted">
                Kelola kategori untuk pemasukan dan pengeluaran.
            </small>
        </div>

        <button type="button" class="btn btn-primary"
                data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-1"></i>
            Tambah Jenis
        </button>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle datatable">
                <thead class="table-light">
                    <tr>
                        <th width="70">No.</th>
                        <th>Nama Jenis</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($jenis)): ?>
                        <?php foreach ($jenis as $index => $item): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($item['nama_jenis']) ?></td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-warning"
                                            title="Ubah"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalUbah"
                                            data-id="<?= esc($item['Id_jenis']) ?>"
                                            data-nama="<?= esc($item['nama_jenis']) ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <form
                                            action="<?= base_url('jenis/hapus/' . $item['Id_jenis']) ?>"
                                            method="post"
                                            data-confirm="Yakin ingin menghapus jenis ini?"
                                            class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                Belum ada data jenis transaksi.
                            </td>
                        </tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1"
     aria-labelledby="labelModalTambah" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('jenis/simpan') ?>" method="post">
                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title" id="labelModalTambah">
                        <i class="fas fa-plus-circle me-2"></i>
                        Tambah Jenis
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_jenis_tambah" class="form-label">
                            Nama Jenis <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="nama_jenis"
                            id="nama_jenis_tambah"
                            class="form-control <?= isset($errors['nama_jenis']) ? 'is-invalid' : '' ?>"
                            maxlength="100"
                            value="<?= esc(old('nama_jenis')) ?>"
                            placeholder="Contoh: Gaji, Makanan, Transportasi"
                            required>
                        <?php if (isset($errors['nama_jenis'])): ?>
                            <div class="invalid-feedback">
                                <?= esc($errors['nama_jenis']) ?>
                            </div>
                        <?php endif ?>
                    </div>
                    <small class="text-muted">
                        Maksimal 100 karakter.
                    </small>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ubah -->
<div class="modal fade" id="modalUbah" tabindex="-1"
     aria-labelledby="labelModalUbah" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formUbahJenis" action="" method="post">
                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title" id="labelModalUbah">
                        <i class="fas fa-edit me-2"></i>
                        Ubah Jenis
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_jenis_ubah" class="form-label">
                            Nama Jenis <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="nama_jenis"
                            id="nama_jenis_ubah"
                            class="form-control"
                            maxlength="100"
                            placeholder="Masukkan nama jenis"
                            required>
                        <div class="invalid-feedback">
                            Nama jenis wajib diisi dan maksimal 100 karakter.
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalUbah = document.getElementById('modalUbah');
    const formUbah = document.getElementById('formUbahJenis');
    const inputNamaUbah = document.getElementById('nama_jenis_ubah');

    modalUbah.addEventListener('show.bs.modal', function (event) {
        const tombol = event.relatedTarget;

        if (!tombol) {
            return;
        }

        const id = tombol.getAttribute('data-id');
        const nama = tombol.getAttribute('data-nama');

        formUbah.action = '<?= base_url('jenis/ubah') ?>/' + encodeURIComponent(id);
        inputNamaUbah.value = nama || '';
    });

    inputNamaUbah.addEventListener('input', function () {
        this.classList.remove('is-invalid');
    });

    formUbah.addEventListener('submit', function (event) {
        if (!inputNamaUbah.value.trim() || inputNamaUbah.value.length > 100) {
            event.preventDefault();
            inputNamaUbah.classList.add('is-invalid');
            inputNamaUbah.focus();
        }
    });

    <?php if ($modalAktif === 'tambah'): ?>
        const modalTambah = new bootstrap.Modal(
            document.getElementById('modalTambah')
        );
        modalTambah.show();
    <?php elseif ($modalAktif === 'ubah' && $editId): ?>
        const tombolEdit = document.querySelector(
            '[data-id="<?= esc($editId) ?>"]'
        );

        if (tombolEdit) {
            bootstrap.Modal.getOrCreateInstance(modalUbah).show();
            formUbah.action = '<?= base_url('jenis/ubah') ?>/<?= esc($editId) ?>';
            inputNamaUbah.value = <?= json_encode(old('nama_jenis') ?? '') ?>;
        }
    <?php endif ?>
});
</script>

<?= $this->endSection() ?>
