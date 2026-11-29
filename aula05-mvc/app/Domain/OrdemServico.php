<?php

declare(strict_types=1);

namespace App\Domain;

use Exception;

class OrdemServico
{
    private int $id;

    private Veiculo $veiculo;

    /** @var Servico[] */
    private array $servicos = [];

    private string $status;

    public function __construct(int $id, Veiculo $veiculo, string $status = 'aberta')
    {
        if ($id < 1) {
            throw new Exception('O ID da ordem de serviço deve ser positivo.');
        }
        if (! in_array($status, ['aberta', 'concluida'], true)) {
            throw new Exception('Status inválido para a ordem de serviço.');
        }

        $this->id = $id;
        $this->veiculo = $veiculo;
        $this->status = $status;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getVeiculo(): Veiculo
    {
        return $this->veiculo;
    }

    /** @return Servico[] */
    public function getServicos(): array
    {
        return $this->servicos;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function adicionarServico(Servico $servico): void
    {
        if ($this->status === 'concluida') {
            throw new Exception('Não é possível adicionar serviços a uma ordem concluída.');
        }
        $this->servicos[] = $servico;
    }

    public function calcularTotal(): float
    {
        $total = 0.0;
        foreach ($this->servicos as $servico) {
            $total += $servico->calcularValor();
        }

        return round($total, 2);
    }

    public function concluir(): void
    {
        $this->status = 'concluida';
    }

    public function paraArray(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'veiculo' => $this->veiculo->paraArray(),
            'servicos' => array_map(fn (Servico $s) => $s->paraArray(), $this->servicos),
            'total' => $this->calcularTotal(),
        ];
    }

    public static function deArray(array $dados): OrdemServico
    {
        $ordem = new OrdemServico(
            (int) $dados['id'],
            Veiculo::deArray($dados['veiculo'])
        );

        foreach ($dados['servicos'] ?? [] as $dadosServico) {
            $ordem->adicionarServico(Servico::deArray($dadosServico));
        }

        if (($dados['status'] ?? 'aberta') === 'concluida') {
            $ordem->concluir();
        }

        return $ordem;
    }
}
