<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/produk-layanan', [PageController::class, 'services'])->name('services');
Route::get('/klien-kami', [PageController::class, 'clients'])->name('clients');
Route::get('/hubungi-kami', [PageController::class, 'contact'])->name('contact');

// PERBAIKAN DI SINI: Pastikan nama rutenya adalah 'inquiry.store'
Route::post('/hubungi-kami', [PageController::class, 'storeInquiry'])->name('inquiry.store');

// Route untuk memproses form penawaran dan lempar ke WhatsApp
Route::post('/kirim-penawaran', [PageController::class, 'kirimWhatsApp'])->name('kirim.penawaran');