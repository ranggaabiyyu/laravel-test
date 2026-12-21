<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('products.index');
});

Route::resource('products', ProductController::class);
Route::get('api/products', [ProductController::class, 'apiData'])->name('products.api');

Route::view('/members', 'pages.placeholder', [
    'title' => 'Member',
    'description' => 'Halaman Master Data Member sedang dalam tahap pengembangan.',
])->name('members.index');

Route::view('/categories', 'pages.placeholder', [
    'title' => 'Categoris',
    'description' => 'Halaman Master Data Categoris sedang dalam tahap pengembangan.',
])->name('categories.index');

Route::view('/users', 'pages.placeholder', [
    'title' => 'Users',
    'description' => 'Halaman Master Data Users sedang dalam tahap pengembangan.',
])->name('users.index');

Route::view('/orders', 'pages.placeholder', [
    'title' => 'Oder',
    'description' => 'Halaman Transaksi Oder sedang dalam tahap pengembangan.',
])->name('orders.index');

Route::view('/transactions/history', 'pages.placeholder', [
    'title' => 'History',
    'description' => 'Halaman Riwayat Transaksi sedang dalam tahap pengembangan.',
])->name('transactions.history');

Route::view('/reports/transactions', 'pages.placeholder', [
    'title' => 'Reports - Transactions',
    'description' => 'Halaman Laporan Transaksi sedang dalam tahap pengembangan.',
])->name('reports.transactions');

Route::view('/reports/products', 'pages.placeholder', [
    'title' => 'Reports - Products',
    'description' => 'Halaman Laporan Produk sedang dalam tahap pengembangan.',
])->name('reports.products');

Route::view('/reports/members', 'pages.placeholder', [
    'title' => 'Reports - Members',
    'description' => 'Halaman Laporan Member sedang dalam tahap pengembangan.',
])->name('reports.members');

Route::view('/logout', 'pages.placeholder', [
    'title' => 'Logout',
    'description' => 'Fitur autentikasi dan logout belum diaktifkan pada aplikasi ini.',
])->name('logout');
