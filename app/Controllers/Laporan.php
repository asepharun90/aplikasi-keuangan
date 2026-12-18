<?php

namespace App\Controllers;

use App\Models\KeuanganModel;

class Laporan extends BaseController
{
    protected KeuanganModel $keuanganModel;

    public function __construct()
    {
        $this->keuanganModel = new KeuanganModel();
    }

    /**
     * Mengambil dan memeriksa filter tanggal serta jenis.
     */
    private function ambilFilter(): array
    {
        $tanggalMulai = trim((string) $this->request->getGet('tanggal_mulai'));
        $tanggalAkhir = trim((string) $this->request->getGet('tanggal_akhir'));
        $jenis        = trim((string) $this->request->getGet('jenis'));

        $filter = [];

        if ($tanggalMulai !== '') {
            if (!$this->tanggalValid($tanggalMulai)) {
                session()->setFlashdata('error', 'Tanggal mulai tidak valid.');
                return [];
            }

            $filter['tanggal_mulai'] = $tanggalMulai;
        }

        if ($tanggalAkhir !== '') {
            if (!$this->tanggalValid($tanggalAkhir)) {
                session()->setFlashdata('error', 'Tanggal akhir tidak valid.');
                return [];
            }

            $filter['tanggal_akhir'] = $tanggalAkhir;
        }

        if (
            isset($filter['tanggal_mulai'], $filter['tanggal_akhir']) &&
            $filter['tanggal_mulai'] > $filter['tanggal_akhir']
        ) {
            session()->setFlashdata(
                'error',
                'Tanggal mulai tidak boleh melebihi tanggal akhir.'
            );

            return [];
        }

        if ($jenis !== '') {
            if (
                !ctype_digit($jenis) ||
                !$this->keuanganModel->getJenisById((int) $jenis)
            ) {
                session()->setFlashdata('error', 'Jenis transaksi tidak valid.');
                return [];
            }

            $filter['jenis'] = (int) $jenis;
        }

        return $filter;
    }

    /**
     * Memastikan format tanggal adalah YYYY-MM-DD.
     */
    private function tanggalValid(string $tanggal): bool
    {
        $date = \DateTime::createFromFormat('!Y-m-d', $tanggal);

        return $date !== false &&
            $date->format('Y-m-d') === $tanggal;
    }

    /**
     * Halaman laporan keuangan gabungan.
     */
    public function keuangan()
    {
        $filter = $this->ambilFilter();

        $transaksi = $this->keuanganModel->getLaporanKeuangan($filter);

        $totalPemasukan   = 0;
        $totalPengeluaran = 0;

        foreach ($transaksi as $row) {
            $totalPemasukan += (float) $row['pemasukan'];
            $totalPengeluaran += (float) $row['pengeluaran'];
        }

        $data = [
            'judul'             => 'Laporan Keuangan',
            'title'             => 'Laporan Keuangan',
            'tipeLaporan'       => 'keuangan',
            'transaksi'         => $transaksi,
            'jenis'             => $this->keuanganModel->getSemuaJenis(),
            'filter'            => $filter,
            'totalPemasukan'    => $totalPemasukan,
            'totalPengeluaran'  => $totalPengeluaran,
            'saldo'             => $totalPemasukan - $totalPengeluaran,
        ];

        return view('laporan/index', $data);
    }

    /**
     * Halaman laporan pemasukan.
     */
    public function pemasukan()
    {
        return $this->tampilkanLaporanTipe('pemasukan');
    }

    /**
     * Halaman laporan pengeluaran.
     */
    public function pengeluaran()
    {
        return $this->tampilkanLaporanTipe('pengeluaran');
    }

    /**
     * Menampilkan laporan berdasarkan jenis transaksi.
     */
    private function tampilkanLaporanTipe(string $tipe)
    {
        $filter = $this->ambilFilter();

        $transaksi = $this->keuanganModel->getSemuaTransaksi(
            $tipe,
            $filter
        );

        $total = 0;

        foreach ($transaksi as $row) {
            $total += (float) $row['jumlah'];
        }

        $data = [
            'judul' => $tipe === 'pemasukan'
                ? 'Laporan Pemasukan'
                : 'Laporan Pengeluaran',
            'title' => $tipe === 'pemasukan'
                ? 'Laporan Pemasukan'
                : 'Laporan Pengeluaran',

            'tipeLaporan' => $tipe,
            'transaksi'   => $transaksi,
            'jenis'       => $this->keuanganModel->getSemuaJenis(),
            'filter'      => $filter,
            'total'       => $total,
        ];

        return view('laporan/index', $data);
    }

    /**
     * Cetak laporan keuangan gabungan.
     */
    public function cetakKeuangan()
    {
        $filter = $this->ambilFilter();

        if (session()->getFlashdata('error')) {
            return redirect()->to(site_url('laporan/keuangan'));
        }

        $transaksi = $this->keuanganModel->getLaporanKeuangan($filter);

        $totalPemasukan   = 0;
        $totalPengeluaran = 0;

        foreach ($transaksi as $row) {
            $totalPemasukan += (float) $row['pemasukan'];
            $totalPengeluaran += (float) $row['pengeluaran'];
        }

        return view('laporan/cetak', [
            'judul'             => 'Laporan Keuangan',
            'tipeLaporan'       => 'keuangan',
            'transaksi'         => $transaksi,
            'filter'            => $filter,
            'totalPemasukan'    => $totalPemasukan,
            'totalPengeluaran'  => $totalPengeluaran,
            'saldo'             => $totalPemasukan - $totalPengeluaran,
            'tanggalCetak'      => date('d-m-Y H:i:s'),
        ]);
    }

    /**
     * Cetak laporan pemasukan.
     */
    public function cetakPemasukan()
    {
        return $this->cetakLaporanTipe('pemasukan');
    }

    /**
     * Cetak laporan pengeluaran.
     */
    public function cetakPengeluaran()
    {
        return $this->cetakLaporanTipe('pengeluaran');
    }

    /**
     * Menyiapkan data cetak berdasarkan jenis transaksi.
     */
    private function cetakLaporanTipe(string $tipe)
    {
        $filter = $this->ambilFilter();

        if (session()->getFlashdata('error')) {
            return redirect()->to(site_url('laporan/' . $tipe));
        }

        $transaksi = $this->keuanganModel->getSemuaTransaksi(
            $tipe,
            $filter
        );

        $total = 0;

        foreach ($transaksi as $row) {
            $total += (float) $row['jumlah'];
        }

        return view('laporan/cetak', [
            'judul' => $tipe === 'pemasukan'
                ? 'Laporan Pemasukan'
                : 'Laporan Pengeluaran',

            'tipeLaporan'  => $tipe,
            'transaksi'    => $transaksi,
            'filter'       => $filter,
            'total'        => $total,
            'tanggalCetak' => date('d-m-Y H:i:s'),
        ]);
    }
}
