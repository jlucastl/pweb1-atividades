@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')
    <h1>404 — Página não encontrada</h1>
    <p>O endereço que você acessou não existe neste sistema.</p>
    <p><a href="{{ route('inicio') }}">Voltar para o início</a></p>
@endsection