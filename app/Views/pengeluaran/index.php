<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $errors = session()->getFlashdata('errors') ?? [];
    $modalAktif = session()->getFlashdata('modal');
    $editId = session()->getFlashdata('edit_id');

    $formatRupiah = static function ($angka) {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    };

    $formatTanggal = static function ($tanggal) {
        return date('d-m-Y', strtotime($tanggal));
    };
?>

<!-- Ringkasan Total Pengeluaran -->
<div class="row mb-3">
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Pengeluaran</p>
                        <h4 class="text-danger fw-bold mb-0">
                            <?= esc($formatRupiah($total)) ?>
                        </h4>
                    </div>
                    <div class="dashboard-icon bg-danger-subtle text-danger">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Pengeluaran -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">
            <i class="fas fa-filter me-2 text-primary"></i>
            Filter Data Pengeluaran
        </h6>
    </div>

    <div class="card-body">
        <form action="<?= base_url('pengeluaran') ?>" method="get">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="filter_jenis" class="form-label">Jenis</label>
                    <select name="jenis" id="filter_jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <?php foreach ($jenis as $itemJenis): ?>
                            <option
                                value="<?= esc($itemJenis['Id_jenis']) ?>"
                                <?= (string) ($filter['jenis'] ?? '') ===
                                    (string) $itemJenis['Id_jenis'] ? 'selected' : '' ?>>
                                <?= esc($itemJenis['nama_jenis']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label for="tanggal_mulai" class="form-label">Dari Tanggal</label>
                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggal_mulai"
                        class="form-control"
                        value="<?= esc($filter['tanggal_mulai'] ?? '') ?>">
                </div>

                <div class="col-12 col-md-3">
                    <label for="tanggal_akhir" class="form-label">Sampai Tanggal</label>
                    <input
                        type="date"
                        name="tanggal_akhir"
                        id="tanggal_akhir"
                        class="form-control"
                        value="<?= esc($filter['tanggal_akhir'] ?? '') ?>">
                </div>

                <div class="col-12 col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search me-1"></i> Filter
                    </button>
                    <a href="<?= base_url('pengeluaran') ?>"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Pengeluaran -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex
                justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1">Daftar Pengeluaran</h5>
            <small class="text-muted">
                Catatan seluruh transaksi uang keluar.
            </small>
        </div>

        <button type="button" class="btn btn-danger"
                data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="fas fa-plus me-1"></i> Tambah Pengeluaran
        </button>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle datatable">
                <thead class="table-light">
                    <tr>
                        <th width="55">No.</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Keterangan</th>
                        <th class="text-end">Jumlah</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pengeluaran)): ?>
                        <?php foreach ($pengeluaran as $index => $item): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($formatTanggal($item['tanggal'])) ?></td>
                                <td>
                                    <span class="badge bg-danger-subtle text-danger">
                                        <?= esc($item['nama_jenis'] ?? '-') ?>
                                    </span>
                                </td>
                                <td><?= esc($item['keterangan']) ?></td>
                                <td class="text-end fw-semibold text-danger">
                                    <?= esc($formatRupiah($item['jumlah'])) ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-warning"
                                            title="Ubah"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalUbah"
                                            data-id="<?= esc($item['Id_pengeluaran']) ?>"
                                            data-jenis="<?= esc($item['jenis']) ?>"
                                            data-tanggal="<?= esc($item['tanggal']) ?>"
                                            data-keterangan="<?= esc($item['keterangan']) ?>"
                                            data-jumlah="<?= esc($item['jumlah']) ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <form
                                            action="<?= base_url('pengeluaran/hapus/' . $item['Id_pengeluaran']) ?>"
                                            method="post"
                                            data-confirm="Yakin ingin menghapus pengeluaran ini?"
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
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data pengeluaran.
                            </td>
                        </tr>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Pengeluaran -->
<div class="modal fade" id="modalTambah" tabindex="-1"
     aria-labelledby="labelModalTambah" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="<?= base_url('pengeluaran/simpan') ?>" method="post">
                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title" id="labelModalTambah">
                        <i class="fas fa-plus-circle me-2"></i>
                        Tambah Pengeluaran
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="jenis_tambah" class="form-label">
                                Jenis Pengeluaran <span class="text-danger">*</span>
                            </label>
                            <select name="jenis" id="jenis_tambah"
                                    class="form-select <?= isset($errors['jenis']) ? 'is-invalid' : '' ?>"
                                    required>
                                <option value="">-- Pilih Jenis --</option>
                                <?php foreach ($jenis as $itemJenis): ?>
                                    <option value="<?= esc($itemJenis['Id_jenis']) ?>"
                                        <?= (string) old('jenis') ===
                                            (string) $itemJenis['Id_jenis'] ? 'selected' : '' ?>>
                                        <?= esc($itemJenis['nama_jenis']) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                            <?php if (isset($errors['jenis'])): ?>
                                <div class="invalid-feedback">
                                    <?= esc($errors['jenis']) ?>
                                </div>
                            <?php endif ?>
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal_tambah" class="form-label">
                                Tanggal <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="tanggal" id="tanggal_tambah"
                                   class="form-control <?= isset($errors['tanggal']) ? 'is-invalid' : '' ?>"
                                   value="<?= esc(old('tanggal') ?? date('Y-m-d')) ?>"
                                   required>
                            <?php if (isset($errors['tanggal'])): ?>
                                <div class="invalid-feedback">
                                    <?= esc($errors['tanggal']) ?>
                                </div>
                            <?php endif ?>
                        </div>

                        <div class="col-12">
                            <label for="keterangan_tambah" class="form-label">
                                Keterangan <span class="text-danger">*</span>
                            </label>
                            <textarea name="keterangan" id="keterangan_tambah"
                                      class="form-control <?= isset($errors['keterangan']) ? 'is-invalid' : '' ?>"
                                      rows="3" maxlength="1000"
                                      placeholder="Contoh: Belanja kebutuhan dapur"
                                      required><?= esc(old('keterangan')) ?></textarea>
                            <?php if (isset($errors['keterangan'])): ?>
                                <div class="invalid-feedback">
                                    <?= esc($errors['keterangan']) ?>
                                </div>
                            <?php endif ?>
                        </div>

                        <div class="col-12">
                            <label for="jumlah_tambah" class="form-label">
                                Jumlah Pengeluaran (Rp)
                                <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="jumlah" id="jumlah_tambah"
                                   class="form-control <?= isset($errors['jumlah']) ? 'is-invalid' : '' ?>"
                                   min="0.01" step="0.01"
                                   value="<?= esc(old('jumlah')) ?>"
                                   placeholder="Contoh: 150000"
                                   required>
                            <?php if (isset($errors['jumlah'])): ?>
                                <div class="invalid-feedback">
                                    <?= esc($errors['jumlah']) ?>
                                </div>
                            <?php endif ?>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-save me-1"></i> Simpan Pengeluaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ubah Pengeluaran -->
<div class="modal fade" id="modalUbah" tabindex="-1"
     aria-labelledby="labelModalUbah" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="formUbahPengeluaran" action="" method="post">
                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title" id="labelModalUbah">
                        <i class="fas fa-edit me-2"></i>
                        Ubah Pengeluaran
                    </h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="jenis_ubah" class="form-label">
                                Jenis Pengeluaran <span class="text-danger">*</span>
                            </label>
                            <select name="jenis" id="jenis_ubah"
                                    class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                <?php foreach ($jenis as $itemJenis): ?>
                                    <option value="<?= esc($itemJenis['Id_jenis']) ?>">
                                        <?= esc($itemJenis['nama_jenis']) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="tanggal_ubah" class="form-label">
                                Tanggal <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="tanggal" id="tanggal_ubah"
                                   class="form-control" required>
                        </div>

                        <div class="col-12">
                            <label for="keterangan_ubah" class="form-label">
                                Keterangan <span class="text-danger">*</span>
                            </label>
                            <textarea name="keterangan" id="keterangan_ubah"
                                      class="form-control" rows="3"
                                      maxlength="1000" required></textarea>
                        </div>

                        <div class="col-12">
                            <label for="jumlah_ubah" class="form-label">
                                Jumlah Pengeluaran (Rp)
                                <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="jumlah" id="jumlah_ubah"
                                   class="form-control" min="0.01"
                                   step="0.01" required>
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
    const formUbah = document.getElementById('formUbahPengeluaran');

    const inputJenis = document.getElementById('jenis_ubah');
    const inputTanggal = document.getElementById('tanggal_ubah');
    const inputKeterangan = document.getElementById('keterangan_ubah');
    const inputJumlah = document.getElementById('jumlah_ubah');

    modalUbah.addEventListener('show.bs.modal', function (event) {
        const tombol = event.relatedTarget;

        if (!tombol) {
            return;
        }

        const id = tombol.getAttribute('data-id');

        formUbah.action = '<?= base_url('pengeluaran/ubah') ?>/' +
            encodeURIComponent(id);

        inputJenis.value = tombol.getAttribute('data-jenis');
        inputTanggal.value = tombol.getAttribute('data-tanggal');
        inputKeterangan.value = tombol.getAttribute('data-keterangan');
        inputJumlah.value = tombol.getAttribute('data-jumlah');
    });

    <?php if ($modalAktif === 'tambah'): ?>
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modalTambah')
        ).show();
    <?php elseif ($modalAktif === 'ubah' && $editId): ?>
        const tombolEdit = document.querySelector(
            '[data-id="<?= esc($editId) ?>"]'
        );

        if (tombolEdit) {
            formUbah.action = '<?= base_url('pengeluaran/ubah') ?>/<?= esc($editId) ?>';

            inputJenis.value = <?= json_encode(old('jenis') ?? '') ?>;
            inputTanggal.value = <?= json_encode(old('tanggal') ?? '') ?>;
            inputKeterangan.value = <?= json_encode(old('keterangan') ?? '') ?>;
            inputJumlah.value = <?= json_encode(old('jumlah') ?? '') ?>;

            bootstrap.Modal.getOrCreateInstance(modalUbah).show();
        }
    <?php endif ?>
});
</script>

<?= $this->endSection() ?>
