<?php

declare(strict_types=1);

namespace App\Domain\Oficina;

use InvalidArgumentException;

class TrocaOleo extends Servico
{
    private const TAXA_FILTRO = 40.0;

    public function tipo(): string
    {
        return 'troca de óleo (por litro)';
    }

    public function calcularValor(float $quantidade): float
    {
        if ($quantidade <= 0) {
            throw new InvalidArgumentException('A quantidade de litros deve ser maior que zero.');
        }

        return ($this->getValorBase() * $quantidade) + self::TAXA_FILTRO;
    }
}