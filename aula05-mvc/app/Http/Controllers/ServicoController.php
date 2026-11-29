<?php

namespace App\Http\Controllers;

use App\Domain\Funilaria;
use App\Domain\Revisao;
use App\Domain\Servico;
use App\Domain\TrocaOleo;
use Illuminate\Http\Request;

class ServicoController extends Controller
{
    private function todosServicos(): array
    {
        $lista = [
            1 => new Revisao('Revisão preventiva de 10.000 km', 180.0, 'basica'),
            2 => new Revisao('Revisão geral de 40.000 km', 240.0, 'completa'),
            3 => new TrocaOleo('Troca de óleo sintético 5W30 + filtro', 60.0, 4.0, 42.5),
            4 => new Funilaria('Reparo e pintura no para-lama dianteiro', 120.0, 3, 95.0),
        ];

        $cadastradosSalvos = session('servicos_cadastrados', []);
        $cadastrados = is_array($cadastradosSalvos) ? $cadastradosSalvos : [];
        $proximoId = count($lista) + 1;
        $servicosValidos = [];

        foreach ($cadastrados as $dadosServico) {
            try {
                $servico = $dadosServico instanceof Servico
                    ? $dadosServico
                    : (is_array($dadosServico) ? Servico::deArray($dadosServico) : null);
            } catch (\Throwable) {
                continue;
            }

            if (! $servico instanceof Servico) {
                continue;
            }

            $lista[$proximoId++] = $servico;
            $servicosValidos[] = $servico->paraArray();
        }

        if (! is_array($cadastradosSalvos) || $servicosValidos !== $cadastradosSalvos) {
            session()->put('servicos_cadastrados', $servicosValidos);
        }

        return $lista;
    }

    public function index()
    {
        return view('servicos.index', ['servicos' => $this->todosServicos()]);
    }

    public function create()
    {
        return view('servicos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'tipo_servico' => 'required|in:revisao,troca_oleo,funilaria',
            'descricao' => 'required|min:3|max:180',
            'preco_base' => 'required|numeric|min:0.01',
            'nivel' => 'required_if:tipo_servico,revisao|in:basica,completa',
            'litros' => 'required_if:tipo_servico,troca_oleo|numeric|min:0.01|max:15',
            'preco_litro' => 'required_if:tipo_servico,troca_oleo|numeric|min:0.01',
            'horas' => 'required_if:tipo_servico,funilaria|integer|min:1|max:200',
            'valor_hora' => 'required_if:tipo_servico,funilaria|numeric|min:0.01',
        ]);

        $servico = match ($dados['tipo_servico']) {
            'revisao' => new Revisao(
                $dados['descricao'],
                (float) $dados['preco_base'],
                $dados['nivel']
            ),
            'troca_oleo' => new TrocaOleo(
                $dados['descricao'],
                (float) $dados['preco_base'],
                (float) $dados['litros'],
                (float) $dados['preco_litro']
            ),
            'funilaria' => new Funilaria(
                $dados['descricao'],
                (float) $dados['preco_base'],
                (int) $dados['horas'],
                (float) $dados['valor_hora']
            ),
        };

        session()->push('servicos_cadastrados', $servico->paraArray());

        return redirect()
            ->route('servicos.index')
            ->with('sucesso', 'Serviço cadastrado com sucesso!');
    }

    public function show(int $id)
    {
        $servicos = $this->todosServicos();

        if (! isset($servicos[$id])) {
            abort(404);
        }

        return view('servicos.show', [
            'id' => $id,
            'servico' => $servicos[$id],
        ]);
    }
}
