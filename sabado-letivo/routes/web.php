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