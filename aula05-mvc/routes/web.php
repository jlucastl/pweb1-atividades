<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/sobre', function () {
    return view('sobre');
})->name('sobre');

Route::redirect('/inicio', '/');

Route::post('/mensagem', function () {
    return 'Mensagem recebida pela Oficina Mecânica';
});

Route::fallback(function () {
    return response('Essa página não existe no sistema', 404);
});

Route::get('/contato', function () {
    return view('contato');
})->name('contato');

Route::get('/servicos/{id}', function (int $id) {
    return "Detalhes do serviço número {$id}";
})->whereNumber('id');

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}! Bem-vindo à Oficina Mecânica.";
});

Route::get('/servicos', function () {
    $servicos = [
        ['nome' => 'Inspeção rápida de pneus', 'preco' => 25.0],
        ['nome' => 'Troca de óleo 5W30', 'preco' => 180.0],
        ['nome' => 'Revisão completa de 10.000 km', 'preco' => 350.0],
    ];

    return view('servicos.index', ['servicos' => $servicos]);
})->name('servicos.index');