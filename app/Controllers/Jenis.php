<?php

namespace App\Controllers;

use App\Models\KeuanganModel;

class Jenis extends BaseController
{
    protected $keuanganModel;

    public function __construct()
    {
        $this->keuanganModel = new KeuanganModel();
    }

    /**
     * Menampilkan seluruh data jenis.
     */
    public function index()
    {
        $data = [
            'title' => 'Data Jenis',
            'jenis' => $this->keuanganModel->getSemuaJenis(),
        ];

        return view('jenis/index', $data);
    }

    /**
     * Menyimpan jenis baru.
     */
    public function simpan()
    {
        $namaJenis = trim((string) $this->request->getPost('nama_jenis'));

        $aturan = [
            'nama_jenis' => [
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required' => 'Nama jenis wajib diisi.',
                    'max_length' => 'Nama jenis maksimal 100 karakter.',
                ],
            ],
        ];

        if (!$this->validate($aturan)) {
            return redirect()->to(base_url('jenis'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('modal', 'tambah');
        }

        $hasil = $this->keuanganModel->tambahJenis([
            'nama_jenis' => $namaJenis,
        ]);

        if ($hasil) {
            return redirect()->to(base_url('jenis'))
                ->with('success', 'Data jenis berhasil ditambahkan.');
        }

        return redirect()->to(base_url('jenis'))
            ->withInput()
            ->with('error', 'Data jenis gagal ditambahkan. Pastikan nama jenis belum digunakan.')
            ->with('modal', 'tambah');
    }

    /**
     * Mengubah jenis berdasarkan ID.
     */
    public function ubah($id)
    {
        $jenis = $this->keuanganModel->getJenisById((int) $id);

        if (!$jenis) {
            return redirect()->to(base_url('jenis'))
                ->with('error', 'Data jenis tidak ditemukan.');
        }

        $namaJenis = trim((string) $this->request->getPost('nama_jenis'));

        $aturan = [
            'nama_jenis' => [
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required' => 'Nama jenis wajib diisi.',
                    'max_length' => 'Nama jenis maksimal 100 karakter.',
                ],
            ],
        ];

        if (!$this->validate($aturan)) {
            return redirect()->to(base_url('jenis'))
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('modal', 'ubah')
                ->with('edit_id', (int) $id);
        }

        $hasil = $this->keuanganModel->ubahJenis((int) $id, [
            'nama_jenis' => $namaJenis,
        ]);

        if ($hasil) {
            return redirect()->to(base_url('jenis'))
                ->with('success', 'Data jenis berhasil diperbarui.');
        }

        return redirect()->to(base_url('jenis'))
            ->with('error', 'Data jenis gagal diperbarui. Pastikan nama jenis belum digunakan.')
            ->with('modal', 'ubah')
            ->with('edit_id', (int) $id);
    }

    /**
     * Menghapus jenis berdasarkan ID.
     */
    public function hapus($id)
    {
        $jenis = $this->keuanganModel->getJenisById((int) $id);

        if (!$jenis) {
            return redirect()->to(base_url('jenis'))
                ->with('error', 'Data jenis tidak ditemukan.');
        }

        try {
            $hasil = $this->keuanganModel->hapusJenis((int) $id);

            if ($hasil) {
                return redirect()->to(base_url('jenis'))
                    ->with('success', 'Data jenis berhasil dihapus.');
            }

            return redirect()->to(base_url('jenis'))
                ->with('error', 'Data jenis gagal dihapus.');
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()->to(base_url('jenis'))
                ->with('error', 'Jenis tidak dapat dihapus karena masih digunakan oleh transaksi.');
        }
    }
}
