<?php

use App\Livewire\Auth\Login;
use App\Livewire\Dashboard as LivewireDashboard;
use App\Livewire\Produto\ProdutoCreate;
use App\Livewire\User\UserIndex;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', Login::class);

Route::get('/dashboard', LivewireDashboard::class)->name('dashboard');

Route::get('/user', UserIndex::class)->middleware('auth')->name('user.index');

Route::get('/produto/create', ProdutoCreate::class);