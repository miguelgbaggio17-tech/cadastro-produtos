<?php

use App\Http\Controllers\ProdutosController;
use Illuminate\Support\Facades\Route;

Route::get('/produtos', [ProdutosController::class, 'index'])->name('produtos');
Route::get('/produtos/create', [ProdutosController::class, 'create'])->name('create');
Route::post('/produtos/create', [ProdutosController::class, 'store'])->name('store');
Route::get('/produtos/{id}/edit', [ProdutosController::class, 'edit'])->name('edit');
Route::put('/produtos/{id}/edit', [ProdutosController::class, 'update'])->name('update');
Route::delete('/produtos/{id}/delete', [ProdutosController::class, 'destroy'])->name('delete');