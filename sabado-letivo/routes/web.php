<?php

use App\Domain\Oficina\TrocaOleo;
use App\Http\Controllers\OrdemServicoController;
use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json([
        'sistema' => 'Oficina Mecânica',
        'status' => 'ok',
    ]);
})->name('status');

Route::get('/manutencao', function () {
    return response('Sistema em manutenção. Tente novamente em breve.', 503)
        ->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('manutencao');

Route::redirect('/inicio', '/', 302);

Route::get('/simular/{quantidade}', function (string $quantidade) {
    $servico = new TrocaOleo('Óleo 5W30 Sintético', 45.0);
    $valor = $servico->calcularValor((float) $quantidade);

    return response(
        "Simulação ({$servico->paraArray()['nome']}): R$ " . number_format($valor, 2, ',', '.'),
        200
    )->header('Content-Type', 'text/plain; charset=UTF-8');
})->where('quantidade', '[0-9]+(\.[0-9]+)?')->name('simular');

Route::get('/', [OrdemServicoController::class, 'inicio'])->name('inicio');
Route::get('/ordens', [OrdemServicoController::class, 'index'])->name('ordens.index');
Route::get('/ordens/nova', [OrdemServicoController::class, 'create'])->name('ordens.create');
Route::post('/ordens', [OrdemServicoController::class, 'store'])->name('ordens.store');
Route::get('/ordens/json', [OrdemServicoController::class, 'jsonLista'])->name('ordens.json');
Route::get('/ordens/{id}', [OrdemServicoController::class, 'show'])->whereNumber('id')->name('ordens.show');
Route::get('/ordens/{id}/json', [OrdemServicoController::class, 'jsonDetalhe'])->whereNumber('id')->name('ordens.json.show');
Route::post('/ordens/{id}/servicos', [OrdemServicoController::class, 'adicionarServico'])->whereNumber('id')->name('ordens.servicos.store');
Route::post('/ordens/{id}/concluir', [OrdemServicoController::class, 'concluir'])->whereNumber('id')->name('ordens.concluir');
Route::get('/sobre', [OrdemServicoController::class, 'sobre'])->name('sobre');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});