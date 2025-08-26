<?php
namespace App\Models;

use CodeIgniter\Model;

class AkunuserModel extends Model
{
    protected $table      = 'akunuser';
    protected $primaryKey = 'id';

    protected $allowedFields = ['nama_lengkap', 'email', 'password'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
}
