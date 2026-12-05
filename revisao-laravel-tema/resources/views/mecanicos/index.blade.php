@extends('layouts.app')

@section('titulo', 'Mecânicos')

@section('conteudo')
    <h1>Equipe de Mecânicos</h1>
    <ul>
        @foreach ($mecanicos as $indice => $mecanico)
            <li>
                <a href="{{ route('mecanicos.show', $indice) }}">
                    {{ $mecanico['nome'] }}
                </a> — {{ $mecanico['especialidade'] }}
            </li>
        @endforeach
    </ul>
@endsection