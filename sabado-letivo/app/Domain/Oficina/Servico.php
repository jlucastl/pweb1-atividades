<?php

declare(strict_types=1);

namespace App\Domain\Oficina;

use InvalidArgumentException;

abstract class Servico
{
    private string $nome;
    private float $valorBase;

    public function __construct(string $nome, float $valorBase)
    {
        if (trim($nome) === '') {
            throw new InvalidArgumentException('O nome do serviço não pode ser vazio.');
        }

        if ($valorBase <= 0) {
            throw new InvalidArgumentException('O valor base deve ser maior que zero.');
        }

        $this->nome = $nome;
        $this->valorBase = $valorBase;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getValorBase(): float
    {
        return $this->valorBase;
    }

    abstract public function tipo(): string;

    abstract public function calcularValor(float $quantidade): float;

    public function paraArray(): array
    {
        return [
            'nome' => $this->nome,
            'tipo' => $this->tipo(),
            'valor_base' => $this->valorBase,
        ];
    }
}