<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AuthGroupsSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'admin', 'description' => 'Administrator website'],
            ['name' => 'user', 'description' => 'Pengguna reguler'],
        ];

        $this->db->table('auth_groups')->insertBatch($data);
    }
}