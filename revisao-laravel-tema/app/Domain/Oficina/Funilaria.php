<?php

declare(strict_types=1);

namespace App\Domain\Oficina;

use InvalidArgumentException;

class Funilaria extends Servico
{
    private const ACRESCIMO_PINTURA = 1.15;

    public function tipo(): string
    {
        return 'funilaria (por peça)';
    }

    public function calcularValor(float $quantidade): float
    {
        if ($quantidade <= 0 || $quantidade != floor($quantidade)) {
            throw new InvalidArgumentException('A quantidade de peças deve ser um número inteiro maior que zero.');
        }

        return ($this->getValorBase() * $quantidade) * self::ACRESCIMO_PINTURA;
    }
}