<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaModel extends Model
{
    protected $table            = 'pengguna';
    protected $primaryKey       = 'id_pengguna';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'password', 'role', 'password_plain'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    public function __construct()
    {
        parent::__construct();
        // Automatically check if 'password_plain' column exists, if not create it
        if (!$this->db->fieldExists('password_plain', 'pengguna')) {
            $this->db->query("ALTER TABLE pengguna ADD COLUMN password_plain VARCHAR(255) DEFAULT NULL");
        }
        
        // Sync any NULL or empty password_plain records to default credentials
        $defaultGuruHash = password_hash('guru123', PASSWORD_BCRYPT);
        $this->db->query("UPDATE pengguna SET password_plain = 'guru123', password = '{$defaultGuruHash}' WHERE role = 'Guru' AND (password_plain IS NULL OR password_plain = '')");
        
        $defaultAdminHash = password_hash('admin123', PASSWORD_BCRYPT);
        $this->db->query("UPDATE pengguna SET password_plain = 'admin123', password = '{$defaultAdminHash}' WHERE role = 'Admin' AND (password_plain IS NULL OR password_plain = '')");
    }

    // Dates
    protected $useTimestamps = false;

    public function findByUsername($username)
    {
        return $this->where('username', $username)->first();
    }
}
