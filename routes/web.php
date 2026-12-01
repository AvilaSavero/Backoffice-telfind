<?php
use App\Http\Controllers\KategoriController;

Route::redirect('/', '/kategori');
Route::resource('kategori', KategoriController::class)->except(['show']);