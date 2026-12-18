
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$isKeuangan  = $tipeLaporan === 'keuangan';
$isPemasukan = $tipeLaporan === 'pemasukan';
?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><?= esc($judul) ?></h4>
            <p class="text-muted mb-0">
                Ringkasan transaksi berdasarkan periode tanggal.
            </p>
        </div>

        <a
            href="<?= site_url('laporan/cetak/' . $tipeLaporan) . '?' . http_build_query($filter) ?>"
            target="_blank"
            class="btn btn-success"
        >
            <i class="fas fa-print me-2"></i>
            Cetak Laporan
        </a>
    </div>

    <!-- FILTER LAPORAN -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form
                method="get"
                action="<?= site_url('laporan/' . $tipeLaporan) ?>"
            >
                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label">Jenis Transaksi</label>
                        <select name="jenis" class="form-select">
                            <option value="">Semua Jenis</option>

                            <?php foreach ($jenis as $item): ?>
                                <option
                                    value="<?= esc($item['Id_jenis']) ?>"
                                    <?= (string) ($filter['jenis'] ?? '') === (string) $item['Id_jenis'] ? 'selected' : '' ?>
                                >
                                    <?= esc($item['nama_jenis']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input
                            type="date"
                            name="tanggal_mulai"
                            class="form-control"
                            value="<?= esc($filter['tanggal_mulai'] ?? '') ?>"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="<?= esc($filter['tanggal_akhir'] ?? '') ?>"
                        >
                    </div>



                    <div class="col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i>
                                Filter
                            </button>

                            <a
                                href="<?= site_url('laporan/' . $tipeLaporan) ?>"
                                class="btn btn-secondary"
                            >
                                Reset
                            </a>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- RINGKASAN -->
    <div class="row g-3 mb-4">

        <?php if ($isKeuangan): ?>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted mb-2">
                            Total Pemasukan
                        </div>

                        <h4 class="fw-bold text-success mb-0">
                            Rp <?= number_format($totalPemasukan, 0, ',', '.') ?>
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted mb-2">
                            Total Pengeluaran
                        </div>

                        <h4 class="fw-bold text-danger mb-0">
                            Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?>
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted mb-2">
                            Saldo Periode
                        </div>

                        <h4 class="fw-bold text-primary mb-0">
                            Rp <?= number_format($saldo, 0, ',', '.') ?>
                        </h4>
                    </div>
                </div>
            </div>

        <?php else: ?>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted mb-2">
                            <?= $isPemasukan ? 'Total Pemasukan' : 'Total Pengeluaran' ?>
                        </div>

                        <h4 class="fw-bold <?= $isPemasukan ? 'text-success' : 'text-danger' ?> mb-0">
                            Rp <?= number_format($total, 0, ',', '.') ?>
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted mb-2">
                            Jumlah Transaksi
                        </div>

                        <h4 class="fw-bold mb-0">
                            <?= count($transaksi) ?> transaksi
                        </h4>
                    </div>
                </div>
            </div>

        <?php endif; ?>

    </div>

    <!-- TABEL LAPORAN -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                Rincian <?= esc($judul) ?>
            </h6>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-bordered table-striped datatable align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>

                            <?php if ($isKeuangan): ?>
                                <th class="text-end">Pemasukan</th>
                                <th class="text-end">Pengeluaran</th>
                                <th class="text-end">Saldo Berjalan</th>
                            <?php else: ?>
                                <th class="text-end">Jumlah</th>
                            <?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($transaksi)): ?>

                            <?php foreach ($transaksi as $index => $row): ?>

                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= date('d-m-Y', strtotime($row['tanggal'])) ?>
                                    </td>

                                    <td>
                                        <?= esc($row['nama_jenis']) ?>

                                        <?php if ($isKeuangan): ?>
                                            <br>

                                            <span class="badge <?= $row['tipe'] === 'pemasukan' ? 'bg-success' : 'bg-danger' ?>">
                                                <?= ucfirst(esc($row['tipe'])) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= esc($row['keterangan']) ?>
                                    </td>

                                    <?php if ($isKeuangan): ?>

                                        <td class="text-end text-success">
                                            <?php if ($row['pemasukan'] > 0): ?>
                                                Rp <?= number_format($row['pemasukan'], 0, ',', '.') ?>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-end text-danger">
                                            <?php if ($row['pengeluaran'] > 0): ?>
                                                Rp <?= number_format($row['pengeluaran'], 0, ',', '.') ?>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-end fw-bold">
                                            Rp <?= number_format($row['saldo_berjalan'], 0, ',', '.') ?>
                                        </td>

                                    <?php else: ?>

                                        <td class="text-end fw-bold">
                                            Rp <?= number_format($row['jumlah'], 0, ',', '.') ?>
                                        </td>

                                    <?php endif; ?>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td
                                    colspan="<?= $isKeuangan ? 7 : 5 ?>"
                                    class="text-center text-muted py-4"
                                >
                                    Tidak ada data transaksi pada periode ini.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
