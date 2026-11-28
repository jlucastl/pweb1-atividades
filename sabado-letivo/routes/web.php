<?php

use App\Domain\Oficina\TrocaOleo;
use App\Http\Controllers\ServicoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio', [
        'sistema' => 'Oficina Mecânica do Sertão',
        'tema' => 'Tema 12: gestão de serviços de oficina mecânica',
    ]);
})->name('inicio');

Route::get('/sobre', function () {
    return 'Sistema de gestão de serviços da Oficina Mecânica (revisão, troca de óleo e funilaria).';
});

Route::get('/status', function () {
    return [
        'sistema' => 'Oficina Mecânica do Sertão',
        'tema' => 'Tema 12 - Oficina Mecânica',
        'autor' => 'SEU NOME AQUI',
        'versao' => '1.0',
    ];
});

Route::get('/simular/{quantidade}', function (float $quantidade) {
    $oleo = new TrocaOleo('Óleo 5W30 Sintético', 45.0);
    $total = number_format($oleo->calcularValor($quantidade), 2, ',', '.');

    return "{$quantidade} L de {$oleo->getNome()} (com filtro) custam R$ {$total}";
})->where('quantidade', '[0-9]+(\.[0-9]+)?');

Route::get('/manutencao', function () {
    return response('Sistema em manutenção', 503);
});

Route::redirect('/inicio', '/');

Route::get('/servicos', [ServicoController::class, 'index'])->name('servicos.index');
Route::get('/servicos/json', [ServicoController::class, 'json'])->name('servicos.json');
Route::get('/servicos/novo', [ServicoController::class, 'create'])->name('servicos.create');
Route::post('/servicos', [ServicoController::class, 'store'])->name('servicos.store');
Route::get('/servicos/{indice}', [ServicoController::class, 'show'])
    ->whereNumber('indice')
    ->name('servicos.show');

Route::fallback(function () {
    return response()->view('nao-encontrada', [], 404);
});