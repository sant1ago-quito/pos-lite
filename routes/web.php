<?php

use App\Livewire\Dashboard;
use App\Livewire\POS;
use App\Livewire\Products;
use App\Livewire\StockEntry;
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

Route::get('/', Dashboard::class)->name('dashboard');
Route::get('/vender', POS::class)->name('pos');
Route::get('/productos', Products::class)->name('products');
Route::get('/entrada-stock', StockEntry::class)->name('stock-entry');
