<?php

use App\Http\Controllers\OrdemServicoController;
use App\Http\Controllers\PaginaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::controller(PaginaController::class)->group(function () {
    Route::get('/', 'inicio')->name('inicio');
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
        Route::get('/json', 'json')->name('json');
        Route::get('/nova', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{indice}', 'show')->whereNumber('indice')->name('show');
        Route::get('/{indice}/simular/{quantidade?}', 'simular')
            ->whereNumber('indice')
            ->where('quantidade', '[0-9]+(\.[0-9]+)?')
            ->name('simular');
    });

Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});