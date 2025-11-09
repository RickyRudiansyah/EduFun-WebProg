<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EduFunController;

// Route Home - Mengarah ke controller index
Route::get('/', [EduFunController::class, 'index'])->name('home');

// Route Category
Route::get('/category/{slug}', [EduFunController::class, 'category'])->name('category');

// Route Writers
Route::get('/writers', [EduFunController::class, 'writers'])->name('writers');
Route::get('/writers/{slug}', [EduFunController::class, 'writerDetail'])->name('writer.detail');

// Route About Us
Route::get('/about', [EduFunController::class, 'about'])->name('about');

// Route Popular
Route::get('/popular', [EduFunController::class, 'popular'])->name('popular');

// Route Detail Artikel
Route::get('/article/{slug}', [EduFunController::class, 'articleDetail'])->name('article.detail');
