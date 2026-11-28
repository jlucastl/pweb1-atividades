<?php

use App\Http\Controllers\OrdemServicoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OrdemServicoController::class, 'inicio'])->name('inicio');
Route::get('/ordens', [OrdemServicoController::class, 'index'])->name('ordens.index');
Route::get('/ordens/nova', [OrdemServicoController::class, 'create'])->name('ordens.create');
Route::post('/ordens', [OrdemServicoController::class, 'store'])->name('ordens.store');
Route::get('/ordens/{id}', [OrdemServicoController::class, 'show'])->whereNumber('id')->name('ordens.show');
Route::post('/ordens/{id}/servicos', [OrdemServicoController::class, 'adicionarServico'])->whereNumber('id')->name('ordens.servicos.store');
Route::post('/ordens/{id}/concluir', [OrdemServicoController::class, 'concluir'])->whereNumber('id')->name('ordens.concluir');
Route::get('/sobre', [OrdemServicoController::class, 'sobre'])->name('sobre');

// Rotas JSON (equivalentes ao ?formato=json)
Route::get('/api/ordens', [OrdemServicoController::class, 'jsonLista'])->name('ordens.json');
Route::get('/api/ordens/{id}', [OrdemServicoController::class, 'jsonDetalhe'])->whereNumber('id')->name('ordens.json.show');