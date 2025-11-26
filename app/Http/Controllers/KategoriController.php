<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KategoriController extends Controller
{
    // INSERT DATA
    public function insert()
    {
        DB::table('m_kategori')->insert([
            'kategori_kode' => 'SMP',
            'kategori_nama' => 'Snack/Makanan ringan'
        ]);

        return "Insert data baru berhasil!";
    }

    // UPDATE DATA
  public function index()
    {
        
        // $data = [
        //     'kategori_kode' => 'SMK',
        //     'kategori_nama' => 'Snack/Makanan Ringan',
        // ];

        // DB::table('m_kategori')->insert($data);

        // echo "Insert data berhasil! <br>";

        // UPDATE DATA 
        $row = DB::table('m_kategori')
            ->where('kategori_kode', 'SMP')
            ->update([
                'kategori_nama' => 'Camilan'
            ]);

        return "Update data berhasil. Jumlah data yang diupdate: " . $row . " baris";
    }

    // DELETE DATA
    public function delete()
    {
        DB::table('m_kategori')
        ->where('kategori_id', 9)
        ->delete();

        return "Data kategori berhasil dihapus!";
    }

    // SELECT DATA
    public function select()
    {
        // Contoh ambil semua data
        $data = DB::table('m_kategori')->get();

        return $data;
    }
}
