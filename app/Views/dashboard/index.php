<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $formatRupiah = static function ($angka) {
        return 'Rp ' . number_format((float) $angka, 0, ',', '.');
    };

    $namaBulan = [
        '01' => 'Jan', '02' => 'Feb', '03' => 'Mar',
        '04' => 'Apr', '05' => 'Mei', '06' => 'Jun',
        '07' => 'Jul', '08' => 'Agu', '09' => 'Sep',
        '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
    ];

    $labelGrafik = [];
    $dataPemasukan = [];
    $dataPengeluaran = [];

    foreach ($grafik as $item) {
        $bagianBulan = substr($item['bulan'], 5, 2);
        $bagianTahun = substr($item['bulan'], 0, 4);

        $labelGrafik[] = $namaBulan[$bagianBulan] . ' ' . $bagianTahun;
        $dataPemasukan[] = (float) $item['pemasukan'];
        $dataPengeluaran[] = (float) $item['pengeluaran'];
    }
?>

<div class="row g-3 mb-4">

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Pemasukan</p>
                        <h4 class="text-success fw-bold mb-0">
                            <?= esc($formatRupiah($totalPemasukan)) ?>
                        </h4>
                    </div>
                    <div class="dashboard-icon bg-success-subtle text-success">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                </div>
                <a href="<?= base_url('pemasukan') ?>"
                   class="small text-decoration-none mt-3 d-inline-block">
                    Lihat pemasukan <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Pengeluaran</p>
                        <h4 class="text-danger fw-bold mb-0">
                            <?= esc($formatRupiah($totalPengeluaran)) ?>
                        </h4>
                    </div>
                    <div class="dashboard-icon bg-danger-subtle text-danger">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>
                <a href="<?= base_url('pengeluaran') ?>"
                   class="small text-decoration-none mt-3 d-inline-block">
                    Lihat pengeluaran <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Saldo Akhir</p>
                        <h4 class="text-primary fw-bold mb-0">
                            <?= esc($formatRupiah($saldo)) ?>
                        </h4>
                    </div>
                    <div class="dashboard-icon bg-primary-subtle text-primary">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <a href="<?= base_url('laporan/keuangan') ?>"
                   class="small text-decoration-none mt-3 d-inline-block">
                    Lihat laporan <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Jumlah Jenis</p>
                        <h4 class="fw-bold mb-0">
                            <?= esc($jumlahJenis) ?>
                        </h4>
                    </div>
                    <div class="dashboard-icon bg-warning-subtle text-warning">
                        <i class="fas fa-tags"></i>
                    </div>
                </div>
                <a href="<?= base_url('jenis') ?>"
                   class="small text-decoration-none mt-3 d-inline-block">
                    Kelola jenis <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

</div>

<div class="row g-3 mb-4">

    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-chart-line me-2 text-primary"></i>
                    Grafik Pemasukan dan Pengeluaran
                </h5>
                <small class="text-muted">
                    Ringkasan transaksi 12 bulan terakhir
                </small>
            </div>
            <div class="card-body">
                <div style="height: 320px;">
                    <canvas id="grafikKeuangan"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row g-3">

    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex
                        justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-history me-2 text-primary"></i>
                    Transaksi Terbaru
                </h5>
                <a href="<?= base_url('laporan/keuangan') ?>"
                   class="btn btn-sm btn-outline-primary">
                    Lihat Laporan
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Tanggal</th>
                                <th>Jenis Transaksi</th>
                                <th>Keterangan</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($transaksiTerbaru)): ?>
                                <?php foreach ($transaksiTerbaru as $index => $transaksi): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <?= esc(date(
                                                'd-m-Y',
                                                strtotime($transaksi['tanggal'])
                                            )) ?>
                                        </td>
                                        <td>
                                            <?php
                                                $tipe = $transaksi['tipe'] ?? '';
                                                $isPemasukan = $tipe === 'pemasukan';
                                            ?>
                                            <span class="badge <?= $isPemasukan
                                                ? 'bg-success'
                                                : 'bg-danger' ?>">
                                                <?= $isPemasukan
                                                    ? 'Pemasukan'
                                                    : 'Pengeluaran' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?= esc($transaksi['keterangan'] ?? '-') ?>
                                        </td>
                                        <td class="text-end fw-semibold">
                                            <?= esc($formatRupiah($transaksi['jumlah'])) ?>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('grafikKeuangan');

    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: <?= json_encode(
                $labelGrafik,
                JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
            ) ?>,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: <?= json_encode($dataPemasukan) ?>,
                    backgroundColor: 'rgba(25, 135, 84, 0.75)',
                    borderColor: '#198754',
                    borderWidth: 1,
                    borderRadius: 5
                },
                {
                    label: 'Pengeluaran',
                    data: <?= json_encode($dataPengeluaran) ?>,
                    backgroundColor: 'rgba(220, 53, 69, 0.75)',
                    borderColor: '#dc3545',
                    borderWidth: 1,
                    borderRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    position: 'top'
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return context.dataset.label + ': Rp ' +
                                new Intl.NumberFormat('id-ID').format(
                                    context.raw
                                );
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return 'Rp ' +
                                new Intl.NumberFormat('id-ID', {
                                    notation: 'compact'
                                }).format(value);
                        }
                    }
                }
            }
        }
    });
});
</script>

<?= $this->endSection() ?>
