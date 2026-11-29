<?php

use App\Http\Controllers\PaginaController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\OrdemController;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');

Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');

Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');

Route::post('/mensagem', function () {
    return 'Mensagem recebida pela Oficina Mecânica';
});

Route::get('/servicos', [ServicoController::class, 'index'])->name('servicos.index');
Route::get('/servicos/create', [ServicoController::class, 'create'])->name('servicos.create');
Route::post('/servicos', [ServicoController::class, 'store'])->name('servicos.store');
Route::get('/servicos/{id}', [ServicoController::class, 'show'])
    ->whereNumber('id')
    ->name('servicos.show');

Route::resource('ordens', OrdemController::class);

Route::fallback(function () {
    return response('Essa página não existe no sistema', 404);
});

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}! Bem-vindo à Oficina Mecânica.";
});
