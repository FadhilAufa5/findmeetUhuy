<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SeedRoles extends Seeder
{
   public function run()
{
    $data = [
        [
            'id'    => 1,
            'title' => 'Administrator',
        ],
        [
            'id'    => 2,
            'title' => 'Member',
        ],
    ];

    $this->db->table('roles')->insertBatch($data);
}

}
