<?php

namespace App\Controllers;

use App\Models\KeuanganModel;

class Pemasukan extends BaseController
{
    protected $keuanganModel;

    public function __construct()
    {
        $this->keuanganModel = new KeuanganModel();
    }

    /**
     * Menampilkan daftar pemasukan dan filter.
     */

public function index()
{
    $filter = [
        'jenis'         => $this->request->getGet('jenis'),
        'tanggal_mulai' => $this->request->getGet('tanggal_mulai'),
        'tanggal_akhir' => $this->request->getGet('tanggal_akhir'),
    ];

    $daftarPemasukan = $this->keuanganModel
        ->getSemuaTransaksi('pemasukan', $filter);

    $total = 0;

    foreach ($daftarPemasukan as $item) {
        $total += (float) $item['jumlah'];
    }

    $data = [
        'title'      => 'Data Pemasukan',
        'pemasukan'  => $daftarPemasukan,
        'jenis'      => $this->keuanganModel->getSemuaJenis(),
        'filter'     => $filter,
        'total'      => $total,
    ];

    return view('pemasukan/index', $data);
}


    /**
     * Menyimpan pemasukan baru.
     */
    public function simpan()
    {
        $aturan = [
            'jenis' => [
                'rules' => 'required|integer',
                'errors' => [
                    'required' => 'Jenis pemasukan wajib dipilih.',
                    'integer'  => 'Jenis pemasukan tidak valid.',
                ],
            ],
            'tanggal' => [
                'rules' => 'required|valid_date[Y-m-d]',
                'errors' => [
                    'required'  => 'Tanggal wajib diisi.',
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
                    'required'     => 'Jumlah pemasukan wajib diisi.',
                    'numeric'      => 'Jumlah harus berupa angka.',
                    'greater_than' => 'Jumlah harus lebih dari nol.',
                ],
            ],
        ];

        if (!$this->validate($aturan)) {
            return redirect()->to(base_url('pemasukan'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('modal', 'tambah');
        }

        $jenisId = (int) $this->request->getPost('jenis');

        // Pastikan jenis benar-benar tersedia.
        $jenis = $this->keuanganModel->getJenisById($jenisId);

        if (!$jenis) {
            return redirect()->to(base_url('pemasukan'))
                ->withInput()
                ->with('error', 'Jenis pemasukan tidak ditemukan.')
                ->with('modal', 'tambah');
        }

        $data = [
            'jenis'      => $jenisId,
            'tanggal'    => $this->request->getPost('tanggal'),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
            'jumlah'     => (float) $this->request->getPost('jumlah'),
        ];

        $hasil = $this->keuanganModel->tambahTransaksi('pemasukan', $data);

        if ($hasil) {
            return redirect()->to(base_url('pemasukan'))
                ->with('success', 'Data pemasukan berhasil ditambahkan.');
        }

        return redirect()->to(base_url('pemasukan'))
            ->withInput()
            ->with('error', 'Data pemasukan gagal disimpan.')
            ->with('modal', 'tambah');
    }

    /**
     * Memperbarui data pemasukan.
     */
    public function ubah($id)
    {
        $id = (int) $id;

        $transaksi = $this->keuanganModel
            ->getTransaksiById('pemasukan', $id);

        if (!$transaksi) {
            return redirect()->to(base_url('pemasukan'))
                ->with('error', 'Data pemasukan tidak ditemukan.');
        }

        $aturan = [
            'jenis' => 'required|integer',
            'tanggal' => 'required|valid_date[Y-m-d]',
            'keterangan' => 'required|max_length[1000]',
            'jumlah' => 'required|numeric|greater_than[0]',
        ];

        if (!$this->validate($aturan)) {
            return redirect()->to(base_url('pemasukan'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('modal', 'ubah')
                ->with('edit_id', $id);
        }

        $jenisId = (int) $this->request->getPost('jenis');

        if (!$this->keuanganModel->getJenisById($jenisId)) {
            return redirect()->to(base_url('pemasukan'))
                ->withInput()
                ->with('error', 'Jenis pemasukan tidak ditemukan.')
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
            ->ubahTransaksi('pemasukan', $id, $data);

        if ($hasil) {
            return redirect()->to(base_url('pemasukan'))
                ->with('success', 'Data pemasukan berhasil diperbarui.');
        }

        return redirect()->to(base_url('pemasukan'))
            ->with('error', 'Data pemasukan gagal diperbarui.')
            ->with('modal', 'ubah')
            ->with('edit_id', $id);
    }

    /**
     * Menghapus pemasukan.
     */
    public function hapus($id)
    {
        $id = (int) $id;

        $transaksi = $this->keuanganModel
            ->getTransaksiById('pemasukan', $id);

        if (!$transaksi) {
            return redirect()->to(base_url('pemasukan'))
                ->with('error', 'Data pemasukan tidak ditemukan.');
        }

        $hasil = $this->keuanganModel
            ->hapusTransaksi('pemasukan', $id);

        if ($hasil) {
            return redirect()->to(base_url('pemasukan'))
                ->with('success', 'Data pemasukan berhasil dihapus.');
        }

        return redirect()->to(base_url('pemasukan'))
            ->with('error', 'Data pemasukan gagal dihapus.');
    }
}
