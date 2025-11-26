<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('m_user')->insert([
            [
                'username' => 'admin',
                'nama' => 'Administrator',
                'password' => Hash::make('admin123'),
                'level_id' => 1
            ],
            [
                'username' => 'staff',
                'nama' => 'Staff Penjualan',
                'password' => Hash::make('staff123'),
                'level_id' => 3
            ]
        ]);
    }
}
