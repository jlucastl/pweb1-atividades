<?php

declare(strict_types=1);

namespace App\Domain\Oficina;

use InvalidArgumentException;

class Revisao extends Servico
{
    public function tipo(): string
    {
        return 'revisão (por pacote)';
    }

    public function calcularValor(float $quantidade): float
    {
        if ($quantidade <= 0 || $quantidade != floor($quantidade)) {
            throw new InvalidArgumentException('A quantidade de revisões deve ser um número inteiro maior que zero.');
        }

        return $this->getValorBase() * $quantidade;
    }
}