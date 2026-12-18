<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;

class KeuanganModel extends Model
{
    /**
     * Model utama aplikasi pencatatan keuangan.
     *
     * Seluruh akses database dilakukan melalui model ini.
     * Tabel utama default adalah jenis.
     */

    protected $table = 'jenis';

    protected $primaryKey = 'Id_jenis';

    protected $returnType = 'array';

    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'nama_jenis'
    ];

    protected $useTimestamps = false;


    /**
     * Daftar tabel transaksi yang diizinkan.
     * Digunakan untuk mencegah penggunaan nama tabel
     * yang tidak dikenal.
     */
    private array $tabelTransaksi = [
        'pemasukan' => 'Id_pemasukan',
        'pengeluaran' => 'Id_pengeluaran'
    ];


    /**
     * Memastikan jenis transaksi valid.
     */
    private function validasiTipe(string $tipe): string
    {
        if (!array_key_exists($tipe, $this->tabelTransaksi)) {
            throw new InvalidArgumentException(
                'Jenis transaksi tidak valid.'
            );
        }

        return $tipe;
    }


    // ==================================================
    // 1. DATA JENIS
    // ==================================================

    /**
     * Mengambil seluruh data jenis.
     */
    public function getSemuaJenis(): array
    {
        return $this->db
            ->table('jenis')
            ->orderBy('nama_jenis', 'ASC')
            ->get()
            ->getResultArray();
    }


    /**
     * Mengambil jenis berdasarkan ID.
     */
    public function getJenisById(int $id): ?array
    {
        return $this->db
            ->table('jenis')
            ->where('Id_jenis', $id)
            ->get()
            ->getRowArray() ?: null;
    }


    /**
     * Menambahkan jenis baru.
     */
    public function tambahJenis(array $data): int
    {
        $data = [
            'nama_jenis' => trim($data['nama_jenis'] ?? '')
        ];

        $this->db->table('jenis')->insert($data);

        return (int) $this->db->insertID();
    }


    /**
     * Mengubah data jenis.
     */
    public function ubahJenis(int $id, array $data): bool
    {
        $data = [
            'nama_jenis' => trim($data['nama_jenis'] ?? '')
        ];

        return $this->db
            ->table('jenis')
            ->where('Id_jenis', $id)
            ->update($data);
    }


    /**
     * Menghapus data jenis.
     */
    public function hapusJenis(int $id): bool
    {
        return $this->db
            ->table('jenis')
            ->where('Id_jenis', $id)
            ->delete();
    }


    // ==================================================
    // 2. DATA PEMASUKAN DAN PENGELUARAN
    // ==================================================

    /**
     * Mengambil seluruh transaksi.
     *
     * Parameter:
     * pemasukan atau pengeluaran
     *
     * Filter yang tersedia:
     * jenis
     * tanggal_mulai
     * tanggal_akhir
     */
    public function getSemuaTransaksi(
        string $tipe,
        array $filter = []
    ): array {

        $tipe = $this->validasiTipe($tipe);

        $builder = $this->db
            ->table($tipe . ' t')
            ->select('t.*, j.nama_jenis')
            ->join(
                'jenis j',
                'j.Id_jenis = t.jenis',
                'inner'
            );

        $this->terapkanFilter($builder, $filter, 't.');

        $builder->orderBy('t.tanggal', 'DESC');

        $builder->orderBy(
            't.' . $this->tabelTransaksi[$tipe],
            'DESC'
        );

        return $builder
            ->get()
            ->getResultArray();
    }


    /**
     * Mengambil transaksi berdasarkan ID.
     */
    public function getTransaksiById(
        string $tipe,
        int $id
    ): ?array {

        $tipe = $this->validasiTipe($tipe);

        $primaryKey = $this->tabelTransaksi[$tipe];

        return $this->db
            ->table($tipe . ' t')
            ->select('t.*, j.nama_jenis')
            ->join(
                'jenis j',
                'j.Id_jenis = t.jenis',
                'inner'
            )
            ->where('t.' . $primaryKey, $id)
            ->get()
            ->getRowArray() ?: null;
    }


    /**
     * Menambahkan transaksi.
     */
    public function tambahTransaksi(
        string $tipe,
        array $data
    ): int {

        $tipe = $this->validasiTipe($tipe);

        $data = [
            'jenis' => (int) ($data['jenis'] ?? 0),
            'tanggal' => $data['tanggal'] ?? null,
            'keterangan' => $data['keterangan'] ?? null,
            'jumlah' => $data['jumlah'] ?? 0
        ];

        $this->db->table($tipe)->insert($data);

        return (int) $this->db->insertID();
    }


    /**
     * Mengubah transaksi.
     */
    public function ubahTransaksi(
        string $tipe,
        int $id,
        array $data
    ): bool {

        $tipe = $this->validasiTipe($tipe);

        $primaryKey = $this->tabelTransaksi[$tipe];

        $data = [
            'jenis' => (int) ($data['jenis'] ?? 0),
            'tanggal' => $data['tanggal'] ?? null,
            'keterangan' => $data['keterangan'] ?? null,
            'jumlah' => $data['jumlah'] ?? 0
        ];

        return $this->db
            ->table($tipe)
            ->where($primaryKey, $id)
            ->update($data);
    }


    /**
     * Menghapus transaksi.
     */
    public function hapusTransaksi(
        string $tipe,
        int $id
    ): bool {

        $tipe = $this->validasiTipe($tipe);

        $primaryKey = $this->tabelTransaksi[$tipe];

        return $this->db
            ->table($tipe)
            ->where($primaryKey, $id)
            ->delete();
    }


    // ==================================================
    // 3. FILTER TRANSAKSI
    // ==================================================

    /**
     * Menerapkan filter jenis dan tanggal.
     *
     * Filter tanggal menggunakan rentang inklusif.
     */
    private function terapkanFilter(
        $builder,
        array $filter,
        string $prefix = ''
    ): void {

        if (
            isset($filter['jenis']) &&
            $filter['jenis'] !== ''
        ) {
            $builder->where(
                $prefix . 'jenis',
                (int) $filter['jenis']
            );
        }

        if (
            !empty($filter['tanggal_mulai'])
        ) {
            $builder->where(
                $prefix . 'tanggal >=',
                $filter['tanggal_mulai']
            );
        }

        if (
            !empty($filter['tanggal_akhir'])
        ) {
            $builder->where(
                $prefix . 'tanggal <=',
                $filter['tanggal_akhir']
            );
        }
    }


    // ==================================================
    // 4. TOTAL TRANSAKSI
    // ==================================================

    /**
     * Menghitung total nominal transaksi.
     *
     * Bisa menggunakan filter jenis dan tanggal.
     */
    public function getTotalTransaksi(
        string $tipe,
        array $filter = []
    ): string {

        $tipe = $this->validasiTipe($tipe);

        $builder = $this->db
            ->table($tipe)
            ->selectSum('jumlah', 'total');

        $this->terapkanFilter($builder, $filter);

        $result = $builder->get()->getRowArray();

        return $result['total'] ?? '0.00';
    }


    /**
     * Menghitung jumlah seluruh jenis.
     */
    public function getJumlahJenis(): int
    {
        return (int) $this->db
            ->table('jenis')
            ->countAllResults();
    }


    // ==================================================
    // 5. TRANSAKSI TERBARU
    // ==================================================

    /**
     * Mengambil transaksi terbaru dari kedua tabel.
     */
    public function getTransaksiTerbaru(
        int $limit = 10
    ): array {

        $limit = max(1, min($limit, 100));

        $hasil = [];

        foreach (['pemasukan', 'pengeluaran'] as $tipe) {

            $primaryKey = $this->tabelTransaksi[$tipe];

            $data = $this->db
                ->table($tipe . ' t')
                ->select(
                    't.' . $primaryKey . ' AS id_transaksi,
                    t.jenis,
                    t.tanggal,
                    t.keterangan,
                    t.jumlah,
                    j.nama_jenis'
                )
                ->join(
                    'jenis j',
                    'j.Id_jenis = t.jenis',
                    'inner'
                )
                ->orderBy('t.tanggal', 'DESC')
                ->orderBy('t.' . $primaryKey, 'DESC')
                ->limit($limit)
                ->get()
                ->getResultArray();

            foreach ($data as $row) {
                $row['tipe_transaksi'] = $tipe;
                $hasil[] = $row;
            }
        }

        // Menggabungkan dan mengurutkan transaksi.
        usort($hasil, function ($a, $b) {

            $tanggal = strcmp(
                $b['tanggal'],
                $a['tanggal']
            );

            if ($tanggal !== 0) {
                return $tanggal;
            }

            return (int) $b['id_transaksi']
                <=> (int) $a['id_transaksi'];
        });

        return array_slice($hasil, 0, $limit);
    }


    public function getGrafikDashboard(): array
    {
        $db = \Config\Database::connect();

        $hasil = [];

        // Menyiapkan 12 bulan terakhir, termasuk bulan tanpa transaksi.
        for ($i = 11; $i >= 0; $i--) {
            $bulan = date('Y-m', strtotime(date('Y-m-01') . " -{$i} months"));

            $hasil[$bulan] = [
                'bulan'       => $bulan,
                'pemasukan'   => 0,
                'pengeluaran' => 0,
            ];
        }

        $tanggalAwal = array_key_first($hasil) . '-01';
        $tanggalAkhir = date('Y-m-t');

        // Rekap pemasukan per bulan.
        $pemasukan = $db->table('pemasukan')
            ->select("DATE_FORMAT(tanggal, '%Y-%m') AS bulan", false)
            ->selectSum('jumlah', 'total')
            ->where('tanggal >=', $tanggalAwal)
            ->where('tanggal <=', $tanggalAkhir)
            ->groupBy("DATE_FORMAT(tanggal, '%Y-%m')", false)
            ->get()
            ->getResultArray();

        foreach ($pemasukan as $row) {
            if (isset($hasil[$row['bulan']])) {
                $hasil[$row['bulan']]['pemasukan'] = (float) $row['total'];
            }
        }

        // Rekap pengeluaran per bulan.
        $pengeluaran = $db->table('pengeluaran')
            ->select("DATE_FORMAT(tanggal, '%Y-%m') AS bulan", false)
            ->selectSum('jumlah', 'total')
            ->where('tanggal >=', $tanggalAwal)
            ->where('tanggal <=', $tanggalAkhir)
            ->groupBy("DATE_FORMAT(tanggal, '%Y-%m')", false)
            ->get()
            ->getResultArray();

        foreach ($pengeluaran as $row) {
            if (isset($hasil[$row['bulan']])) {
                $hasil[$row['bulan']]['pengeluaran'] = (float) $row['total'];
            }
        }

        return array_values($hasil);
    }


    /**
     * Mengambil laporan gabungan pemasukan dan pengeluaran.
     * Saldo berjalan dihitung dari transaksi dalam periode yang dipilih.
     */
    public function getLaporanKeuangan(array $filter = []): array
    {
        $pemasukan = $this->getSemuaTransaksi('pemasukan', $filter);
        $pengeluaran = $this->getSemuaTransaksi('pengeluaran', $filter);

        $transaksi = [];

        foreach ($pemasukan as $row) {
            $row['tipe'] = 'pemasukan';
            $row['id_transaksi'] = (int) $row['Id_pemasukan'];
            $transaksi[] = $row;
        }

        foreach ($pengeluaran as $row) {
            $row['tipe'] = 'pengeluaran';
            $row['id_transaksi'] = (int) $row['Id_pengeluaran'];
            $transaksi[] = $row;
        }

        // Urutkan dari tanggal paling awal.
        usort($transaksi, static function ($a, $b) {
            $hasilTanggal = strcmp($a['tanggal'], $b['tanggal']);

            if ($hasilTanggal !== 0) {
                return $hasilTanggal;
            }

            return $a['id_transaksi'] <=> $b['id_transaksi'];
        });

        // Hitung saldo berjalan.
        $saldoBerjalan = 0;

        foreach ($transaksi as &$row) {
            $jumlah = (float) $row['jumlah'];

            if ($row['tipe'] === 'pemasukan') {
                $saldoBerjalan += $jumlah;
                $row['pemasukan'] = $jumlah;
                $row['pengeluaran'] = 0;
            } else {
                $saldoBerjalan -= $jumlah;
                $row['pemasukan'] = 0;
                $row['pengeluaran'] = $jumlah;
            }

            $row['saldo_berjalan'] = $saldoBerjalan;
        }

        unset($row);

        return $transaksi;
    }


}
