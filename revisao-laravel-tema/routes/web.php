<?php

use App\Domain\Oficina\TrocaOleo;
use App\Http\Controllers\OrdemServicoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/status', function () {
    return response()->json([
        'sistema' => 'Oficina Mecânica',
        'status' => 'ok',
    ]);
})->name('status');

Route::view('/manutencao', 'manutencao', [], 503);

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
Route::view('/sobre', 'sobre', [
    'sistema' => 'Oficina Mecânica',
    'versao' => '2.0',
])->name('sobre');

Route::permanentRedirect('/catalogo', '/ordens');

Route::match(['get', 'post'], '/contato', function (Request $request) {
    if ($request->isMethod('post')) {
        $request->validate([
            'mensagem' => 'required|min:10',
        ]);

        return back()->with('sucesso', 'Mensagem recebida com sucesso pela oficina!');
    }

    return view('contato');
})->name('contato');

Route::any('/eco', function (Request $request) {
    return [
        'verbo' => $request->method(),
        'dados' => $request->all(),
    ];
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
