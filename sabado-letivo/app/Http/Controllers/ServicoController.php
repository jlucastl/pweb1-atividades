<?php

namespace App\Http\Controllers;

use App\Domain\Oficina\Funilaria;
use App\Domain\Oficina\Revisao;
use App\Domain\Oficina\Servico;
use App\Domain\Oficina\TrocaOleo;
use Illuminate\Http\Request;
use InvalidArgumentException;

class ServicoController extends Controller
{
    private function criar(array $dados): Servico
    {
        return match ($dados['tipo']) {
            'revisao' => new Revisao($dados['nome'], (float) $dados['valor_base']),
            'troca_oleo' => new TrocaOleo($dados['nome'], (float) $dados['valor_base']),
            'funilaria' => new Funilaria($dados['nome'], (float) $dados['valor_base']),
            default => throw new InvalidArgumentException('Tipo de serviço inválido.'),
        };
    }

    private function itens(): array
    {
        $fixos = [
            new Revisao('Revisão Preventiva 10.000 km', 280.0),
            new TrocaOleo('Óleo 5W30 Sintético', 45.0),
            new Funilaria('Reparo de Para-lama', 320.0),
        ];

        $cadastrados = array_map(
            fn (array $dados) => $this->criar($dados),
            session('servicos', [])
        );

        return array_merge($fixos, $cadastrados);
    }

    public function index()
    {
        return view('servicos.index', [
            'servicos' => $this->itens(),
        ]);
    }

    public function show(int $indice)
    {
        $itens = $this->itens();

        if (!isset($itens[$indice])) {
            abort(404);
        }

        return view('servicos.show', [
            'servico' => $itens[$indice],
            'indice' => $indice,
        ]);
    }

    public function json()
    {
        $dados = array_map(
            fn (Servico $servico) => $servico->paraArray(),
            $this->itens()
        );

        return response()->json($dados);
    }

    public function create()
    {
        return view('servicos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo' => 'required|in:revisao,troca_oleo,funilaria',
            'nome' => 'required|min:3',
            'valor_base' => 'required|numeric',
        ]);

        try {
            $servico = $this->criar($dados);
        } catch (InvalidArgumentException $e) {
            return back()
                ->withErrors(['valor_base' => $e->getMessage()])
                ->withInput();
        }

        session()->push('servicos', $dados);

        return redirect()
            ->route('servicos.index')
            ->with('sucesso', "{$servico->getNome()} cadastrado!");
    }
}