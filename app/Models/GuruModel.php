<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
    protected $table            = 'guru';
    protected $primaryKey       = 'id_guru';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_pengguna', 'nama_guru', 'jabatan', 'nip', 'no_hp', 'jenis_kelamin', 'alamat', 'email', 'foto'];

    // Dates
    protected $useTimestamps    = false;

    public function __construct()
    {
        parent::__construct();
        // Automatically check if 'foto' column exists, if not create it
        if (!$this->db->fieldExists('foto', 'guru')) {
            $this->db->query("ALTER TABLE guru ADD COLUMN foto VARCHAR(255) DEFAULT NULL");
        }
    }

    public function getGuruWithUser($id = null)
    {
        $builder = $this->db->table('guru g')
            ->select('g.*, u.username, u.password_plain')
            ->join('pengguna u', 'u.id_pengguna = g.id_pengguna');

        if ($id) {
            return $builder->where('g.id_guru', $id)->get()->getRowArray();
        }
        return $builder->get()->getResultArray();
    }

    public function getGuruByUserId($userId)
    {
        return $this->where('id_pengguna', $userId)->first();
    }
}