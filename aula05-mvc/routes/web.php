<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sobre', function () {
    return 'Sistema da Oficina Mecânica';
})->name('sobre');

Route::redirect('/inicio', '/');

Route::fallback(function () {
    return response('Essa página não existe no sistema da Oficina Mecânica.', 404);
});

Route::get('/contato', function () {
    return view('contato');
});

Route::get('/servicos/{id}', function (int $id) {
    return "Detalhes do serviço número {$id}";
})->whereNumber('id');

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}! Bem-vindo à Oficina Mecânica.";
});