<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleController;

// User Routes
Route::get('/user', [UserController::class, 'index']);          // daftar user
Route::get('/user/tambah', [UserController::class, 'tambah']); // form tambah
Route::post('/user/tambah_simpan', [UserController::class, 'tambah_simpan']); 
Route::delete('/user/hapus/{id}', [UserController::class, 'hapus'])->name('user.hapus');

Route::get('/user/ubah/{id}', [UserController::class, 'ubah']);
Route::put('/user/ubah_simpan/{id}', [UserController::class, 'ubah_simpan']);

// Kategori Routes
Route::get('/kategori/insert', [KategoriController::class, 'insert']);
Route::get('/kategori/update', [KategoriController::class, 'index']);
Route::get('/kategori/delete', [KategoriController::class, 'delete']);
Route::get('/kategori/select', [KategoriController::class, 'select']);

// Other Routes
Route::get('/', HomeController::class);
Route::get('/about', [AboutController::class, 'index']);
Route::get('/articles/{id}', [ArticleController::class, 'show']);
Route::get('/greeting', function () {
    return view('hello', ['name' => 'Ara']); 
});
Route::get('/level', function () {
    $levels = DB::table('m_level')->get();
    return view('level.index', ['data' => $levels]);
});
Route::get('/kategori', function () {
    $kategori = DB::table('m_kategori')->get();
    return view('kategori.index', ['data' => $kategori]);
});
Route::get('/supplier', function () {
    $supplier = DB::table('m_supplier')->get();
    return view('supplier.index', ['data' => $supplier]);
});
;
