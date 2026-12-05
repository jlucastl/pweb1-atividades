@extends('layouts.app')

@section('titulo', 'Ajuda Administrativa')

@section('conteudo')
    <h1>Ajuda da Área Administrativa</h1>
    <p>Use o painel para acompanhar quantos serviços foram cadastrados na sessão e limpar os dados de teste quando necessário.</p>
    <p><a href="{{ route('admin.painel') }}">Voltar ao painel</a></p>
@endsection