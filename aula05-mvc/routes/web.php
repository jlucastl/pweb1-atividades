<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sobre', function () {
    return 'Sistema da Oficina Mecânica - Controle de serviços e ordens';
});

Route::get('/contato', function () {
    return view('contato');
});