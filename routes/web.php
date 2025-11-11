<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard as LivewireDashboard;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\Produtos;
use App\Livewire\StockManagement;
use App\Livewire\User\UserEdit;
use App\Livewire\User\UserIndex;
use Illuminate\Support\Facades\Route;


Route::get('/', Login::class)->name('login');
Route::get('/dashboard', LivewireDashboard::class)->middleware('auth')->name('dashboard');
Route::get('/user', UserIndex::class)->middleware('auth')->name('user.index');
Route::get('/user/edit/{id}', UserEdit::class)->middleware('auth')->name('user.edit');

Route::get('/produtos', Produtos::class)->name('products')->middleware('auth');
Route::get('/stock', StockManagement::class)->name('stock')->middleware('auth');