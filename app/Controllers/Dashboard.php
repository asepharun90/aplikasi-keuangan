<?php

namespace App\Controllers;

use App\Models\KeuanganModel;

class Dashboard extends BaseController
{
    protected $keuanganModel;

    public function __construct()
    {
        $this->keuanganModel = new KeuanganModel();
    }

    public function index()
    {
        $totalPemasukan = (float) $this->keuanganModel
            ->getTotalTransaksi('pemasukan');

        $totalPengeluaran = (float) $this->keuanganModel
            ->getTotalTransaksi('pengeluaran');

        $data = [
            'title'             => 'Dashboard',
            'totalPemasukan'    => $totalPemasukan,
            'totalPengeluaran'  => $totalPengeluaran,
            'saldo'             => $totalPemasukan - $totalPengeluaran,
            'jumlahJenis'       => $this->keuanganModel->getJumlahJenis(),
            'transaksiTerbaru'  => $this->keuanganModel
                ->getTransaksiTerbaru(10),
            'grafik'            => $this->keuanganModel
                ->getGrafikDashboard(),
        ];

        return view('dashboard/index', $data);
    }
}
