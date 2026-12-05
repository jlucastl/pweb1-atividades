<?php

use App\Http\Controllers\OrdemServicoController;
use App\Http\Controllers\PaginaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MecanicoController;

Route::get('/', [OrdemServicoController::class, 'inicio'])->name('inicio');

Route::controller(PaginaController::class)->group(function () {
    Route::match(['get', 'post'], '/contato', 'contato')->name('contato');
});

Route::view('/sobre', 'sobre', [
    'sistema' => 'Oficina Mecânica',
    'versao' => '2.0',
])->name('sobre');

Route::view('/manutencao', 'manutencao', [], 503);
Route::redirect('/inicio', '/');
Route::permanentRedirect('/catalogo', '/ordens');

Route::get('/status', function () {
    return [
        'sistema' => 'Oficina Mecânica',
        'tema' => 'Tema 12 — Oficina Mecânica',
        'autor' => 'João Lucas Teixeira Leite',
        'versao' => '2.0',
    ];
})->name('status');

Route::any('/eco', function (Request $request) {
    return [
        'verbo' => $request->method(),
        'dados' => $request->all(),
    ];
});

Route::controller(OrdemServicoController::class)
    ->prefix('ordens')
    ->name('ordens.')
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/json', 'jsonLista')->name('json');
        Route::get('/nova', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{id}', 'show')->whereNumber('id')->name('show');
        Route::get('/{indice}/simular/{quantidade?}', 'simular')
            ->whereNumber('indice')
            ->where('quantidade', '[0-9]+(\.[0-9]+)?')
            ->name('simular');
        Route::post('/{id}/servicos', 'adicionarServico')
            ->whereNumber('id')
            ->name('servicos.store');
        Route::post('/{id}/concluir', 'concluir')
            ->whereNumber('id')
            ->name('concluir');
        Route::get('/{id}/json', 'jsonDetalhe')
            ->whereNumber('id')
            ->name('json.show');
    });

Route::prefix('admin')
    ->name('admin.')
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/', 'painel')->name('painel');
        Route::post('/limpar', 'limpar')->name('limpar');
        Route::view('/ajuda', 'admin.ajuda')->name('ajuda');
    });

Route::resource('mecanicos', MecanicoController::class)
    ->except(['create', 'store', 'edit', 'update', 'destroy']);

Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});