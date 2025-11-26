<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('m_supplier')->insert([
            ['supplier_kode' => 'SUP01', 'supplier_nama' => 'PT Sumber Makmur', 'supplier_alamat' => 'Jl. Soekarno Hatta No.1', 'supplier_telp' => '08123456789'],
            ['supplier_kode' => 'SUP02', 'supplier_nama' => 'UD Berkah Jaya', 'supplier_alamat' => 'Jl. Veteran No.5', 'supplier_telp' => '08122334455'],
        ]);
    }
}
