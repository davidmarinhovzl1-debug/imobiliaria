<?php

use App\Http\Controllers\ConcelhoController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\ImovelController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/imoveis')->name('inicio');

Route::get('/imoveis', [ImovelController::class, 'index'])->name('imoveis.index');
Route::get('/imoveis/{imovel}', [ImovelController::class, 'show'])->name('imoveis.show');

Route::get('/concelhos', [ConcelhoController::class, 'index'])->name('concelhos.index');
Route::get('/concelhos/{concelho}', [ConcelhoController::class, 'show'])->name('concelhos.show');

Route::get('/contactos', [ContactoController::class, 'index'])->name('contactos.index');
Route::post('/contactos', [ContactoController::class, 'store'])->name('contactos.store');

Route::fallback(fn () => abort(404))->name('fallback');
