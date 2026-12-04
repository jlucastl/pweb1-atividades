@extends('layouts.app')

@section('titulo', 'Cadastrar Serviço')

@section('conteudo')
    <h1>Cadastrar novo serviço</h1>

    <form method="POST" action="{{ route('servicos.store') }}">
        @csrf

        <p>
            <label>Tipo:
                <select name="tipo">
                    <option value="revisao" @selected(old('tipo') === 'revisao')>Revisão (por pacote)</option>
                    <option value="troca_oleo" @selected(old('tipo') === 'troca_oleo')>Troca de óleo (por litro)</option>
                    <option value="funilaria" @selected(old('tipo') === 'funilaria')>Funilaria (por peça)</option>
                </select>
            </label>
        </p>
        @error('tipo') <small class="erro">{{ $message }}</small> @enderror

        <p>
            <label>Nome:
                <input type="text" name="nome" value="{{ old('nome') }}">
            </label>
        </p>
        @error('nome') <small class="erro">{{ $message }}</small> @enderror

        <p>
            <label>Valor base (R$):
                <input type="text" name="valor_base" value="{{ old('valor_base') }}">
            </label>
        </p>
        @error('valor_base') <small class="erro">{{ $message }}</small> @enderror

        <p><button type="submit">Cadastrar</button></p>
    </form>
@endsection