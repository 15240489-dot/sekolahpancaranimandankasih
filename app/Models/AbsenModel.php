<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsenModel extends Model
{
    protected $table            = 'absen';
    protected $primaryKey       = 'id_absen';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_guru', 'id_user', 'id_admin', 'tanggal', 'jam_masuk', 'jam_keluar',
        'foto_masuk', 'foto_keluar', 'lokasi_masuk', 'lokasi_keluar', 'status', 'keterlambatan'
    ];

    // Dates
    protected $useTimestamps    = false;

    /**
     * Ambil absensi hari ini milik guru tertentu
     */
    public function getHariIni($guruId)
    {
        return $this->where('id_guru', $guruId)
                    ->where('tanggal', date('Y-m-d'))
                    ->first();
    }

    /**
     * Rekap absensi bulan ini per guru
     */
    public function getRekapBulan($guruId, $bulan = null, $tahun = null)
    {
        $bulan  = $bulan  ?? date('m');
        $tahun  = $tahun  ?? date('Y');

        return $this->select("
            SUM(CASE WHEN status='Hadir' OR status='Terlambat' THEN 1 ELSE 0 END) as hadir,
            SUM(CASE WHEN status='Izin'  THEN 1 ELSE 0 END) as izin,
            SUM(CASE WHEN status='Sakit' THEN 1 ELSE 0 END) as sakit,
            SUM(CASE WHEN status='Alpa'  THEN 1 ELSE 0 END) as alpa
        ")
        ->where('id_guru', $guruId)
        ->where('MONTH(tanggal)', $bulan)
        ->where('YEAR(tanggal)', $tahun)
        ->first();
    }

    /**
     * Riwayat absensi per guru dengan pagination
     */
    public function getRiwayat($guruId, $limit = 30, $offset = 0)
    {
        return $this->where('id_guru', $guruId)
                    ->orderBy('tanggal', 'DESC')
                    ->findAll($limit, $offset);
    }

    /**
     * Semua absensi hari ini (untuk admin)
     */
    public function getAbsensiHariIniAdmin()
    {
        return $this->db->table('absen a')
            ->select('a.*, g.nama_guru, g.jabatan')
            ->join('guru g', 'g.id_guru = a.id_guru')
            ->where('a.tanggal', date('Y-m-d'))
            ->orderBy('a.jam_masuk', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Data rekap untuk laporan admin
     */
    public function getRekapAdmin($tanggalAwal, $tanggalAkhir, $guruId = null)
    {
        $builder = $this->db->table('guru g')
            ->select("
                g.id_guru, g.nama_guru, g.jabatan,
                SUM(CASE WHEN a.status='Hadir' OR a.status='Terlambat' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN a.status='Izin'  THEN 1 ELSE 0 END) as izin,
                SUM(CASE WHEN a.status='Sakit' THEN 1 ELSE 0 END) as sakit,
                SUM(CASE WHEN a.status='Alpa'  THEN 1 ELSE 0 END) as alpa,
                COUNT(a.id_absen) as total_hari
            ")
            ->join('absen a', "a.id_guru = g.id_guru AND a.tanggal BETWEEN '$tanggalAwal' AND '$tanggalAkhir'", 'left')
            ->groupBy('g.id_guru');

        if ($guruId) {
            $builder->where('g.id_guru', $guruId);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Detail absensi dengan data guru (untuk admin)
     */
    public function getDetailAbsensi($tanggalAwal, $tanggalAkhir, $guruId = null, $status = null)
    {
        $builder = $this->db->table('absen a')
            ->select('a.*, g.nama_guru, g.jabatan')
            ->join('guru g', 'g.id_guru = a.id_guru')
            ->where('a.tanggal >=', $tanggalAwal)
            ->where('a.tanggal <=', $tanggalAkhir)
            ->orderBy('a.tanggal', 'DESC');

        if ($guruId) $builder->where('a.id_guru', $guruId);
        if ($status) $builder->where('a.status', $status);

        return $builder->get()->getResultArray();
    }

    /**
     * Statistik harian untuk chart (30 hari terakhir)
     */
    public function getStatistikHarian()
    {
        return $this->db->query("
            SELECT tanggal,
                SUM(CASE WHEN status='Hadir' THEN 1 ELSE 0 END) as hadir,
                SUM(CASE WHEN status='Alpa'  THEN 1 ELSE 0 END) as alpa
            FROM absen
            WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY tanggal
            ORDER BY tanggal ASC
        ")->getResultArray();
    }
}