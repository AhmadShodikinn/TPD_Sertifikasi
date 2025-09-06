<?php

use App\Http\Controllers\ArsipSuratController;
use App\Http\Controllers\CategoriesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('dashboard.home');
// });

// Route::get('/unggah', function () {
//     return view('letters.upload');
// });

// Route::get('/lihat', function () {
//     return view('letters.read');
// });

// Route::get('/update', function () {
//     return view('letters.update');
// });

Route::resource('arsip', ArsipSuratController::class);

// Route::get('/kategori', function () {
//     return view('dashboard.category');
// });

// Route::get('/tambah-kategori', function () {
//     return view('categories.create');
// });


// Route::get('/ubah-kategori', function () {
//     return view('categories.update');
// });


Route::resource('categories', CategoriesController::class);

Route::get('/about', function () {
    return view('dashboard.about');
});




