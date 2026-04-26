<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'beranda'])->name('home');
Route::get('/post/{post}', [HomeController::class, 'show'])->name('post.show');

// Filament otomatis handle /admin dan /admin/login

// Tambahkan ini di routes/web.php
// Kita pakai HomeController (sesuaikan dengan nama controller halaman utamamu)
Route::get('/semua-informasi', [App\Http\Controllers\HomeController::class, 'semuaPostingan'])->name('post.index');