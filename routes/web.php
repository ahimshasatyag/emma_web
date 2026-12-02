<?php

use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil-perusahaan', [CompanyProfileController::class, 'index'])->name('company.profile');
Route::get('/product', [ProductController::class, 'index'])->name('product');
Route::get('/product/{category}', [ProductController::class, 'category'])->name('product.category');
Route::get('/product/{category}/{slug}', [ProductController::class, 'show'])->name('product.detail');
Route::get('/media', [MediaController::class, 'index'])->name('media');
Route::get('/media/semua', [MediaController::class, 'all'])->name('media.all');
Route::get('/media/{slug}', [MediaController::class, 'show'])->name('media.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
