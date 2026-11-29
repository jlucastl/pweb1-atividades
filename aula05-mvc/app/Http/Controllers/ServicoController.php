<?php

namespace App\Http\Controllers;

use App\Domain\Funilaria;
use App\Domain\Revisao;
use App\Domain\TrocaOleo;

class ServicoController extends Controller
{
    private function listarServicos(): array
    {
        return [
            1 => new Revisao('Revisão preventiva de 10.000 km', 180.0, 'basica'),
            2 => new Revisao('Revisão geral de 40.000 km', 240.0, 'completa'),
            3 => new TrocaOleo('Troca de óleo sintético 5W30 + filtro', 60.0, 4.0, 42.5),
            4 => new Funilaria('Reparo e pintura no para-lama dianteiro', 120.0, 3, 95.0),
        ];
    }

    public function index()
    {
        $servicos = $this->listarServicos();

        return view('servicos.index', ['servicos' => $servicos]);
    }

    public function show(int $id)
    {
        $servicos = $this->listarServicos();

        if (!isset($servicos[$id])) {
            abort(404);
        }

        return view('servicos.show', [
            'id' => $id,
            'servico' => $servicos[$id],
        ]);
    }
}