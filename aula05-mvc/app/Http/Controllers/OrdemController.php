<?php

namespace App\Http\Controllers;

use App\Domain\Cliente;
use App\Domain\Funilaria;
use App\Domain\OrdemServico;
use App\Domain\Revisao;
use App\Domain\TrocaOleo;
use App\Domain\Veiculo;
use Illuminate\Http\Request;

class OrdemController extends Controller
{
    private function ordensDaSessao(): array
    {
        $ordensSalvas = session('ordens', []);
        $ordens = is_array($ordensSalvas) ? $ordensSalvas : [];
        $ordensValidas = [];

        foreach ($ordens as $indice => $dadosOrdem) {
            try {
                $ordem = $dadosOrdem instanceof OrdemServico
                    ? $dadosOrdem
                    : (is_array($dadosOrdem) ? OrdemServico::deArray($dadosOrdem) : null);
            } catch (\Throwable) {
                continue;
            }

            if ($ordem instanceof OrdemServico) {
                $ordensValidas[$indice] = $ordem;
            }
        }

        if ($ordensValidas !== $ordensSalvas) {
            session(['ordens' => array_values(array_map(
                static fn (OrdemServico $ordem): array => $ordem->paraArray(),
                $ordensValidas
            ))]);
            $ordensValidas = array_values($ordensValidas);
        }

        return $ordensValidas;
    }

    public function index()
    {
        $ordens = $this->ordensDaSessao();

        return view('ordens.index', ['ordens' => $ordens]);
    }

    public function create()
    {
        return view('ordens.create');
    }

    public function store(Request $request)
    {
        $anoMaximo = (int) date('Y') + 1;

        $dados = $request->validate([
            'nome' => 'required|min:3|max:100',
            'telefone' => ['required', 'regex:/^[0-9()+\-\s]{8,20}$/'],
            'placa' => ['required', 'regex:/^[A-Za-z]{3}[0-9][A-Za-z0-9][0-9]{2}$/'],
            'modelo' => 'required|min:2|max:80',
            'ano' => "required|integer|min:1950|max:{$anoMaximo}",
            'tipo_servico' => 'required|in:revisao,troca_oleo,funilaria',
            'descricao' => 'required|min:3|max:180',
            'preco_base' => 'required|numeric|min:0.01',
            'nivel' => 'required_if:tipo_servico,revisao|in:basica,completa',
            'litros' => 'required_if:tipo_servico,troca_oleo|numeric|min:0.01|max:15',
            'preco_litro' => 'required_if:tipo_servico,troca_oleo|numeric|min:0.01',
            'horas' => 'required_if:tipo_servico,funilaria|integer|min:1|max:200',
            'valor_hora' => 'required_if:tipo_servico,funilaria|numeric|min:0.01',
        ]);

        $ordens = $this->ordensDaSessao();
        $novoId = session('ordens_ultimo_id', 0) + 1;

        $cliente = new Cliente($novoId, $dados['nome'], $dados['telefone']);
        $veiculo = new Veiculo(
            $novoId,
            $cliente,
            strtoupper($dados['placa']),
            $dados['modelo'],
            (int) $dados['ano']
        );

        $servico = match ($dados['tipo_servico']) {
            'revisao' => new Revisao($dados['descricao'], (float) $dados['preco_base'], $dados['nivel']),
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

        $ordem = new OrdemServico($novoId, $veiculo);
        $ordem->adicionarServico($servico);

        $ordens[] = $ordem->paraArray();
        session([
            'ordens' => $ordens,
            'ordens_ultimo_id' => $novoId,
        ]);

        return redirect()
            ->route('ordens.index')
            ->with('sucesso', "Ordem de serviço #{$novoId} cadastrada com sucesso!");
    }

    public function show(string $id)
    {
        $ordens = $this->ordensDaSessao();

        if (! ctype_digit($id) || ! isset($ordens[(int) $id])) {
            abort(404);
        }

        return view('ordens.show', [
            'indice' => (int) $id,
            'ordem' => $ordens[(int) $id],
        ]);
    }

    public function edit(string $id)
    {
        abort(404);
    }

    public function update(Request $request, string $id)
    {
        abort(404);
    }

    public function destroy(string $id)
    {
        $ordens = $this->ordensDaSessao();

        if (! ctype_digit($id) || ! isset($ordens[(int) $id])) {
            abort(404);
        }

        unset($ordens[(int) $id]);
        session(['ordens' => array_values($ordens)]);

        return redirect()
            ->route('ordens.index')
            ->with('sucesso', 'Ordem de serviço excluída com sucesso.');
    }
}
