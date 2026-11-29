<?php

namespace Tests\Feature;

use Tests\TestCase;

class OrdemControllerTest extends TestCase
{
    public function test_new_order_remains_visible_after_redirect_to_index(): void
    {
        $this->post(route('ordens.store'), [
            'nome' => 'Cliente novo',
            'telefone' => '11999990000',
            'placa' => 'DEF1G23',
            'modelo' => 'Carro novo',
            'ano' => '2024',
            'tipo_servico' => 'revisao',
            'descricao' => 'Revisao inicial',
            'preco_base' => '120.00',
            'nivel' => 'basica',
        ])
            ->assertRedirect(route('ordens.index'))
            ->assertSessionHas('ordens.0.id', 1);

        $this->get(route('ordens.index'))
            ->assertOk()
            ->assertSee('Cliente novo')
            ->assertSee('Carro novo')
            ->assertSee('120,00');
    }

    public function test_completed_order_saved_as_array_can_be_listed_and_opened(): void
    {
        $ordem = [
            'id' => 7,
            'status' => 'concluida',
            'veiculo' => [
                'id' => 7,
                'cliente' => [
                    'id' => 7,
                    'nome' => 'Cliente de teste',
                    'telefone' => '11999990000',
                ],
                'placa' => 'ABC1D23',
                'modelo' => 'Carro de teste',
                'ano' => 2024,
            ],
            'servicos' => [[
                'tipo' => 'revisao',
                'descricao' => 'Revisao concluida',
                'precoBase' => 150.0,
                'valorFinal' => 150.0,
                'nivel' => 'basica',
            ]],
            'total' => 150.0,
        ];

        $this->withSession(['ordens' => [$ordem]])
            ->get(route('ordens.index'))
            ->assertOk()
            ->assertSee('Cliente de teste')
            ->assertSee('concluida')
            ->assertSee('150,00')
            ->assertSessionHas('ordens.0.status', 'concluida');

        $this->get(route('ordens.show', 0))
            ->assertOk()
            ->assertSee('Revisao concluida')
            ->assertSee('Cliente de teste');
    }
}
