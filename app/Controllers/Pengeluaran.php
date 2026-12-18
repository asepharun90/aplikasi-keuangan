<?php

namespace App\Controllers;

use App\Models\KeuanganModel;

class Pengeluaran extends BaseController
{
    protected $keuanganModel;

    public function __construct()
    {
        $this->keuanganModel = new KeuanganModel();
    }

    /**
     * Menampilkan daftar pengeluaran dan filter.
     */
    public function index()
    {
        $filter = [
            'jenis'         => $this->request->getGet('jenis'),
            'tanggal_mulai' => $this->request->getGet('tanggal_mulai'),
            'tanggal_akhir' => $this->request->getGet('tanggal_akhir'),
        ];

        $daftarPengeluaran = $this->keuanganModel
            ->getSemuaTransaksi('pengeluaran', $filter);

        // Menghitung total berdasarkan hasil filter.
        $total = 0;

        foreach ($daftarPengeluaran as $item) {
            $total += (float) $item['jumlah'];
        }

        $data = [
            'title'       => 'Data Pengeluaran',
            'pengeluaran' => $daftarPengeluaran,
            'jenis'       => $this->keuanganModel->getSemuaJenis(),
            'filter'      => $filter,
            'total'       => $total,
        ];

        return view('pengeluaran/index', $data);
    }

    /**
     * Menyimpan pengeluaran baru.
     */
    public function simpan()
    {
        $aturan = [
            'jenis' => [
                'rules' => 'required|integer',
                'errors' => [
                    'required' => 'Jenis pengeluaran wajib dipilih.',
                    'integer'  => 'Jenis pengeluaran tidak valid.',
                ],
            ],
            'tanggal' => [
                'rules' => 'required|valid_date[Y-m-d]',
                'errors' => [
                    'required'   => 'Tanggal wajib diisi.',
                    'valid_date' => 'Format tanggal tidak valid.',
                ],
            ],
            'keterangan' => [
                'rules' => 'required|max_length[1000]',
                'errors' => [
                    'required'   => 'Keterangan wajib diisi.',
                    'max_length' => 'Keterangan maksimal 1000 karakter.',
                ],
            ],
            'jumlah' => [
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required'     => 'Jumlah pengeluaran wajib diisi.',
                    'numeric'      => 'Jumlah harus berupa angka.',
                    'greater_than' => 'Jumlah harus lebih dari nol.',
                ],
            ],
        ];

        if (!$this->validate($aturan)) {
            return redirect()->to(base_url('pengeluaran'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('modal', 'tambah');
        }

        $jenisId = (int) $this->request->getPost('jenis');

        // Memastikan jenis tersedia.
        if (!$this->keuanganModel->getJenisById($jenisId)) {
            return redirect()->to(base_url('pengeluaran'))
                ->withInput()
                ->with('error', 'Jenis pengeluaran tidak ditemukan.')
                ->with('modal', 'tambah');
        }

        $data = [
            'jenis'      => $jenisId,
            'tanggal'    => $this->request->getPost('tanggal'),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
            'jumlah'     => (float) $this->request->getPost('jumlah'),
        ];

        $hasil = $this->keuanganModel
            ->tambahTransaksi('pengeluaran', $data);

        if ($hasil) {
            return redirect()->to(base_url('pengeluaran'))
                ->with('success', 'Data pengeluaran berhasil ditambahkan.');
        }

        return redirect()->to(base_url('pengeluaran'))
            ->withInput()
            ->with('error', 'Data pengeluaran gagal disimpan.')
            ->with('modal', 'tambah');
    }

    /**
     * Mengubah data pengeluaran.
     */
    public function ubah($id)
    {
        $id = (int) $id;

        $transaksi = $this->keuanganModel
            ->getTransaksiById('pengeluaran', $id);

        if (!$transaksi) {
            return redirect()->to(base_url('pengeluaran'))
                ->with('error', 'Data pengeluaran tidak ditemukan.');
        }

        $aturan = [
            'jenis'      => 'required|integer',
            'tanggal'    => 'required|valid_date[Y-m-d]',
            'keterangan' => 'required|max_length[1000]',
            'jumlah'     => 'required|numeric|greater_than[0]',
        ];

        if (!$this->validate($aturan)) {
            return redirect()->to(base_url('pengeluaran'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('modal', 'ubah')
                ->with('edit_id', $id);
        }

        $jenisId = (int) $this->request->getPost('jenis');

        if (!$this->keuanganModel->getJenisById($jenisId)) {
            return redirect()->to(base_url('pengeluaran'))
                ->withInput()
                ->with('error', 'Jenis pengeluaran tidak ditemukan.')
                ->with('modal', 'ubah')
                ->with('edit_id', $id);
        }

        $data = [
            'jenis'      => $jenisId,
            'tanggal'    => $this->request->getPost('tanggal'),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
            'jumlah'     => (float) $this->request->getPost('jumlah'),
        ];

        $hasil = $this->keuanganModel
            ->ubahTransaksi('pengeluaran', $id, $data);

        if ($hasil) {
            return redirect()->to(base_url('pengeluaran'))
                ->with('success', 'Data pengeluaran berhasil diperbarui.');
        }

        return redirect()->to(base_url('pengeluaran'))
            ->with('error', 'Data pengeluaran gagal diperbarui.')
            ->with('modal', 'ubah')
            ->with('edit_id', $id);
    }

    /**
     * Menghapus data pengeluaran.
     */
    public function hapus($id)
    {
        $id = (int) $id;

        $transaksi = $this->keuanganModel
            ->getTransaksiById('pengeluaran', $id);

        if (!$transaksi) {
            return redirect()->to(base_url('pengeluaran'))
                ->with('error', 'Data pengeluaran tidak ditemukan.');
        }

        $hasil = $this->keuanganModel
            ->hapusTransaksi('pengeluaran', $id);

        if ($hasil) {
            return redirect()->to(base_url('pengeluaran'))
                ->with('success', 'Data pengeluaran berhasil dihapus.');
        }

        return redirect()->to(base_url('pengeluaran'))
            ->with('error', 'Data pengeluaran gagal dihapus.');
    }
}
