<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// --- ADMIN --- //

// menampilakn halaman produk
Route::get('/admin', [ProductController::class, 'indexAdmin'])->name('admin.index');

// menampilkan halaman tambah 
Route::get('/admin/create', [ProductController::class, 'create'])-> name('admin.create');

// dari tombol tambah di up ke database pake method post
Route::post('/admin/submit', [ProductController::class, 'submit'])->name('admin.submit');

// buat edit waktu masuk ke halaman edit
Route::get('/admin/edit/{id}', [ProductController::class, 'edit'])->name('admin.edit');

// buat edit waktu habis ngisi terus peruabahan
Route::put('/admin/update/{id}', [ProductController::class, 'update'])->name('admin.update');

// Delete
Route::post('/admin/delete/{id}', [ProductController::class, 'delete'])->name('admin.delete');



// --- USER --- //

Route::get('/', function () {
    return view('user.index');
})->name('home');;

Route::get('/catalog', [ProductController::class, 'indexUser'])->name('user.catalog');
