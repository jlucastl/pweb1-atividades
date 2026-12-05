<?php

namespace App\Http\Controllers;

use App\Domain\Oficina\Funilaria;
use App\Domain\Oficina\Revisao;
use App\Domain\Oficina\TrocaOleo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrdemServicoController extends Controller
{
    private string $arquivo;

    public function __construct()
    {
        $this->arquivo = storage_path('app/ordens.json');
    }

    public function inicio(): View
    {
        $ordens = $this->carregarOrdens();
        $abertas = count(array_filter($ordens, fn (array $o) => $o['status'] === 'aberta'));
        $ultimas = array_slice(array_reverse($ordens), 0, 4);

        return view('inicio', [
            'totalOrdens' => count($ordens),
            'abertas' => $abertas,
            'concluidas' => count($ordens) - $abertas,
            'ultimas' => $ultimas,
        ]);
    }

    public function index(): View
    {
        $ordens = array_reverse($this->carregarOrdens());

        return view('ordens.index', compact('ordens'));
    }

    public function create(): View
    {
        return view('ordens.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'min:3', 'max:100'],
            'telefone' => ['required', 'string', 'max:20'],
            'placa' => ['required', 'string', 'max:7'],
            'modelo' => ['required', 'string', 'max:80'],
            'ano' => ['required', 'integer', 'min:1950', 'max:' . ((int) date('Y') + 1)],
            ...$this->regrasServico(),
        ]);

        $ordens = $this->carregarOrdens();
        $novoId = empty($ordens) ? 1 : (max(array_column($ordens, 'id')) + 1);

        $servico = $this->montarServico($dados);

        $novaOrdem = [
            'id' => $novoId,
            'status' => 'aberta',
            'cliente' => [
                'nome' => trim($dados['nome']),
                'telefone' => trim($dados['telefone']),
            ],
            'veiculo' => [
                'placa' => strtoupper(trim($dados['placa'])),
                'modelo' => trim($dados['modelo']),
                'ano' => (int) $dados['ano'],
            ],
            'servicos' => [$servico],
            'total' => $servico['valor'],
        ];

        $ordens[] = $novaOrdem;
        $this->salvarOrdens($ordens);

        return redirect()
            ->route('ordens.show', $novoId)
            ->with('sucesso', 'Ordem de serviço cadastrada com sucesso.');
    }

    public function show(int $id): View
    {
        $ordem = $this->buscarOrdem($id);

        if ($ordem === null) {
            abort(404);
        }

        return view('ordens.show', compact('ordem'));
    }

    public function adicionarServico(Request $request, int $id): RedirectResponse
    {
        $dados = $request->validate($this->regrasServico());

        $ordens = $this->carregarOrdens();
        $indice = $this->buscarIndice($ordens, $id);

        if ($indice === null) {
            abort(404);
        }

        if ($ordens[$indice]['status'] !== 'aberta') {
            return redirect()
                ->route('ordens.show', $id)
                ->with('erro', 'Esta ordem está concluída e não recebe novos serviços.');
        }

        $servico = $this->montarServico($dados);
        $ordens[$indice]['servicos'][] = $servico;
        $ordens[$indice]['total'] = array_sum(array_column($ordens[$indice]['servicos'], 'valor'));

        $this->salvarOrdens($ordens);

        return redirect()
            ->route('ordens.show', $id)
            ->with('sucesso', 'Serviço adicionado à ordem com sucesso.');
    }

    public function concluir(int $id): RedirectResponse
    {
        $ordens = $this->carregarOrdens();
        $indice = $this->buscarIndice($ordens, $id);

        if ($indice === null) {
            abort(404);
        }

        $ordens[$indice]['status'] = 'concluida';
        $this->salvarOrdens($ordens);

        return redirect()
            ->route('ordens.show', $id)
            ->with('sucesso', 'Ordem de serviço concluída com sucesso.');
    }

    public function simular(Request $request, int $indice, float $quantidade = 1)
    {
        $servico = $this->itens()[$indice] ?? abort(404);
        $total = $servico->calcularValor($quantidade);

        if ($request->query('formato') === 'json') {
            return response()->json([
                'servico' => $servico->getNome(),
                'tipo' => $servico->tipo(),
                'quantidade' => $quantidade,
                'total' => $total,
            ]);
        }

        return view('ordens.simular', compact('servico', 'indice', 'quantidade', 'total'));
    }

    public function sobre(): View
    {
        return view('sobre');
    }

    public function jsonLista(): JsonResponse
    {
        $ordens = $this->carregarOrdens();

        return response()->json([
            'sistema' => 'Oficina Mecânica',
            'quantidade' => count($ordens),
            'ordens' => $ordens,
        ], 200, [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    public function jsonDetalhe(int $id): JsonResponse
    {
        $ordem = $this->buscarOrdem($id);

        if ($ordem === null) {
            return response()->json(
                ['erro' => 'Ordem de serviço não encontrada.'],
                404,
                [],
                JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
            );
        }

        return response()->json($ordem, 200, [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    private function regrasServico(): array
    {
        return [
            'tipo_servico' => ['required', 'in:revisao,troca_oleo,funilaria'],
            'descricao' => ['required', 'string', 'max:180'],
            'preco_base' => ['required', 'numeric', 'min:0'],
            'nivel' => ['nullable', 'required_if:tipo_servico,revisao', 'in:basica,completa'],
            'litros' => ['nullable', 'required_if:tipo_servico,troca_oleo', 'numeric', 'min:0.01', 'max:15'],
            'preco_litro' => ['nullable', 'required_if:tipo_servico,troca_oleo', 'numeric', 'min:0.01'],
            'horas' => ['nullable', 'required_if:tipo_servico,funilaria', 'integer', 'min:1', 'max:200'],
            'valor_hora' => ['nullable', 'required_if:tipo_servico,funilaria', 'numeric', 'min:0.01'],
        ];
    }

    private function montarServico(array $dados): array
    {
        $tipo = $dados['tipo_servico'];
        $precoBase = (float) $dados['preco_base'];

        $servico = [
            'tipo' => $tipo,
            'nome' => match ($tipo) {
                'revisao' => 'Revisão',
                'troca_oleo' => 'Troca de óleo',
                'funilaria' => 'Funilaria',
                default => 'Serviço',
            },
            'descricao' => trim($dados['descricao']),
            'preco_base' => $precoBase,
        ];

        if ($tipo === 'revisao') {
            $nivel = $dados['nivel'] ?? 'basica';
            $servico['nivel'] = $nivel;
            $servico['valor'] = $nivel === 'completa' ? $precoBase * 1.5 : $precoBase;
        } elseif ($tipo === 'troca_oleo') {
            $litros = (float) $dados['litros'];
            $precoLitro = (float) $dados['preco_litro'];
            $servico['litros'] = $litros;
            $servico['preco_litro'] = $precoLitro;
            $servico['valor'] = $precoBase + ($litros * $precoLitro);
        } elseif ($tipo === 'funilaria') {
            $horas = (int) $dados['horas'];
            $valorHora = (float) $dados['valor_hora'];
            $servico['horas'] = $horas;
            $servico['valor_hora'] = $valorHora;
            $servico['valor'] = $precoBase + ($horas * $valorHora);
        }

        return $servico;
    }

    private function carregarOrdens(): array
    {
        if (!file_exists($this->arquivo)) {
            return [];
        }

        $conteudo = file_get_contents($this->arquivo);
        $dados = json_decode($conteudo ?: '[]', true);

        return is_array($dados) ? $dados : [];
    }

    private function salvarOrdens(array $ordens): void
    {
        $pasta = dirname($this->arquivo);
        if (!is_dir($pasta)) {
            mkdir($pasta, 0755, true);
        }

        file_put_contents(
            $this->arquivo,
            json_encode(array_values($ordens), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );
    }

    private function buscarOrdem(int $id): ?array
    {
        foreach ($this->carregarOrdens() as $ordem) {
            if ((int) $ordem['id'] === $id) {
                return $ordem;
            }
        }

        return null;
    }

    private function buscarIndice(array $ordens, int $id): ?int
    {
        foreach ($ordens as $indice => $ordem) {
            if ((int) $ordem['id'] === $id) {
                return $indice;
            }
        }

        return null;
    }

    private function itens(): array
    {
        return [
            new Revisao('Revisão Preventiva 10.000 km', 280.0),
            new TrocaOleo('Óleo 5W30 Sintético', 45.0),
            new Funilaria('Reparo de Para-lama', 320.0),
        ];
    }
}

