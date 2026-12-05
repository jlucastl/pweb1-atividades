<?php

namespace App\Http\Controllers;

class MecanicoController extends Controller
{
    private function itens(): array
    {
        return [
            [
                'nome' => 'Carlos Eduardo',
                'especialidade' => 'Motor e Revisão Geral',
                'experiencia' => '12 anos',
            ],
            [
                'nome' => 'Marcos Antônio',
                'especialidade' => 'Troca de Óleo e Suspensão',
                'experiencia' => '7 anos',
            ],
            [
                'nome' => 'Raimundo Nonato',
                'especialidade' => 'Funilaria e Pintura',
                'experiencia' => '15 anos',
            ],
        ];
    }

    public function index()
    {
        return view('mecanicos.index', [
            'mecanicos' => $this->itens(),
        ]);
    }

    public function show(string $mecanico)
    {
        $lista = $this->itens();

        if (! ctype_digit($mecanico) || ! isset($lista[(int) $mecanico])) {
            abort(404);
        }

        return view('mecanicos.show', [
            'mecanico' => $lista[(int) $mecanico],
            'indice' => (int) $mecanico,
        ]);
    }
}