@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <h1>Contato — Oficina Mecânica</h1>

    <form method="POST" action="{{ route('contato') }}">
        @csrf
        <p>
            <label for="mensagem">Mensagem (mínimo 10 caracteres):</label><br>
            <textarea id="mensagem" name="mensagem" rows="4" cols="40">{{ old('mensagem') }}</textarea>
        </p>
        @error('mensagem')
            <small style="color: red;">{{ $message }}</small>
        @enderror
        <p><button type="submit">Enviar mensagem</button></p>
    </form>
@endsection