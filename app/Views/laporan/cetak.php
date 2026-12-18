<?php
$isKeuangan = $tipeLaporan === 'keuangan';
$isPemasukan = $tipeLaporan === 'pemasukan';

$formatRupiah = static function ($angka) {
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
};

$tanggalMulai = $filter['tanggal_mulai'] ?? '';
$tanggalAkhir = $filter['tanggal_akhir'] ?? '';

if ($tanggalMulai !== '' && $tanggalAkhir !== '') {
    $periode = date('d-m-Y', strtotime($tanggalMulai))
        . ' s.d. '
        . date('d-m-Y', strtotime($tanggalAkhir));
} elseif ($tanggalMulai !== '') {
    $periode = 'Mulai ' . date('d-m-Y', strtotime($tanggalMulai));
} elseif ($tanggalAkhir !== '') {
    $periode = 'Sampai ' . date('d-m-Y', strtotime($tanggalAkhir));
} else {
    $periode = 'Semua Periode';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($judul) ?></title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #222;
            font-size: 12px;
            margin: 0;
            padding: 25px;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            margin: auto;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            font-size: 20px;
            margin: 0 0 8px;
            text-transform: uppercase;
        }

        .header p {
            margin: 4px 0;
        }

        .info {
            margin-bottom: 18px;
            line-height: 1.8;
        }

        .summary {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .summary-item {
            flex: 1;
            border: 1px solid #bbb;
            padding: 10px;
        }

        .summary-item span {
            display: block;
            color: #555;
            margin-bottom: 7px;
        }

        .summary-item strong {
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #777;
            padding: 8px;
            vertical-align: top;
        }

        th {
            background: #eee;
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row {
            font-weight: bold;
            background: #f2f2f2;
        }

        .footer {
            margin-top: 35px;
            display: flex;
            justify-content: flex-end;
        }

        .signature {
            width: 220px;
            text-align: center;
            line-height: 1.7;
        }

        .signature-space {
            height: 65px;
        }

        .actions {
            margin-bottom: 20px;
            display: flex;
            gap: 8px;
        }

        .btn {
            display: inline-block;
            padding: 9px 14px;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            color: white;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-print {
            background: #198754;
        }

        .btn-back {
            background: #6c757d;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 12mm;
            }

            body {
                padding: 0;
                font-size: 10px;
            }

            .container {
                max-width: none;
            }

            .actions {
                display: none !important;
            }

            .summary-item {
                break-inside: avoid;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-footer-group;
            }
        }

        @media screen and (max-width: 700px) {
            body {
                padding: 12px;
            }

            .summary {
                flex-direction: column;
            }

            .table-wrapper {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- TOMBOL AKSI -->
    <div class="actions">
        <button
            type="button"
            class="btn btn-print"
            onclick="window.print()"
        >
            Cetak / Simpan PDF
        </button>

        <button
            type="button"
            class="btn btn-back"
            onclick="window.close()"
        >
            Tutup
        </button>
    </div>

    <!-- HEADER LAPORAN -->
    <div class="header">
        <h2><?= esc($judul) ?></h2>
        <p><strong>Laporan Keuangan</strong></p>
        <p>Periode: <?= esc($periode) ?></p>
    </div>

    <!-- INFORMASI LAPORAN -->
    <div class="info">
        <div>
            <strong>Tanggal Cetak:</strong>
            <?= esc($tanggalCetak) ?>
        </div>

        <div>
            <strong>Jenis Laporan:</strong>
            <?= esc($judul) ?>
        </div>

        <div>
            <strong>Jumlah Transaksi:</strong>
            <?= count($transaksi) ?> transaksi
        </div>
    </div>

    <!-- RINGKASAN -->
    <div class="summary">

        <?php if ($isKeuangan): ?>

            <div class="summary-item">
                <span>Total Pemasukan</span>
                <strong><?= $formatRupiah($totalPemasukan) ?></strong>
            </div>

            <div class="summary-item">
                <span>Total Pengeluaran</span>
                <strong><?= $formatRupiah($totalPengeluaran) ?></strong>
            </div>

            <div class="summary-item">
                <span>Saldo Periode</span>
                <strong><?= $formatRupiah($saldo) ?></strong>
            </div>

        <?php else: ?>

            <div class="summary-item">
                <span>
                    <?= $isPemasukan ? 'Total Pemasukan' : 'Total Pengeluaran' ?>
                </span>
                <strong><?= $formatRupiah($total) ?></strong>
            </div>

        <?php endif; ?>

    </div>

    <!-- TABEL TRANSAKSI -->
    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th width="35">No</th>
                    <th width="85">Tanggal</th>
                    <th>Jenis</th>
                    <th>Keterangan</th>

                    <?php if ($isKeuangan): ?>
                        <th width="120">Pemasukan</th>
                        <th width="120">Pengeluaran</th>
                        <th width="125">Saldo Berjalan</th>
                    <?php else: ?>
                        <th width="140">Jumlah</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($transaksi)): ?>

                    <?php foreach ($transaksi as $index => $row): ?>

                        <tr>
                            <td class="text-center">
                                <?= $index + 1 ?>
                            </td>

                            <td class="text-center">
                                <?= date('d-m-Y', strtotime($row['tanggal'])) ?>
                            </td>

                            <td>
                                <?= esc($row['nama_jenis']) ?>

                                <?php if ($isKeuangan): ?>
                                    (<?= ucfirst(esc($row['tipe'])) ?>)
                                <?php endif; ?>
                            </td>

                            <td><?= esc($row['keterangan']) ?></td>

                            <?php if ($isKeuangan): ?>

                                <td class="text-right">
                                    <?= $row['pemasukan'] > 0
                                        ? $formatRupiah($row['pemasukan'])
                                        : '-' ?>
                                </td>

                                <td class="text-right">
                                    <?= $row['pengeluaran'] > 0
                                        ? $formatRupiah($row['pengeluaran'])
                                        : '-' ?>
                                </td>

                                <td class="text-right">
                                    <?= $formatRupiah($row['saldo_berjalan']) ?>
                                </td>

                            <?php else: ?>

                                <td class="text-right">
                                    <?= $formatRupiah($row['jumlah']) ?>
                                </td>

                            <?php endif; ?>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td
                            colspan="<?= $isKeuangan ? 7 : 5 ?>"
                            class="text-center"
                        >
                            Tidak ada data transaksi.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

            <?php if (!empty($transaksi)): ?>
                <tfoot>

                    <?php if ($isKeuangan): ?>

                        <tr class="total-row">
                            <td colspan="4" class="text-right">
                                TOTAL
                            </td>

                            <td class="text-right">
                                <?= $formatRupiah($totalPemasukan) ?>
                            </td>

                            <td class="text-right">
                                <?= $formatRupiah($totalPengeluaran) ?>
                            </td>

                            <td class="text-right">
                                <?= $formatRupiah($saldo) ?>
                            </td>
                        </tr>

                    <?php else: ?>

                        <tr class="total-row">
                            <td colspan="4" class="text-right">
                                TOTAL
                            </td>

                            <td class="text-right">
                                <?= $formatRupiah($total) ?>
                            </td>
                        </tr>

                    <?php endif; ?>

                </tfoot>
            <?php endif; ?>

        </table>

    </div>

    <!-- TANDA TANGAN -->
    <div class="footer">
        <div class="signature">
            <p>
                Dicetak pada <?= esc(date('d-m-Y')) ?>
            </p>

            <p>Mengetahui,</p>

            <div class="signature-space"></div>

            <p>
                ______________________
            </p>
            <p>Penanggung Jawab</p>
        </div>
    </div>

</div>

</body>
</html>
