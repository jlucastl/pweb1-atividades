<?php

namespace Tests\Feature;

use Tests\TestCase;

class ServicoControllerTest extends TestCase
{
    public function test_stored_service_details_survive_session_round_trip(): void
    {
        $this->post(route('servicos.store'), [
            'tipo_servico' => 'revisao',
            'descricao' => 'Revisao de teste 20.000 km',
            'preco_base' => '175.50',
            'nivel' => 'basica',
        ])
            ->assertRedirect(route('servicos.index'))
            ->assertSessionHas('servicos_cadastrados.0.tipo', 'revisao');

        $this->get(route('servicos.index'))
            ->assertOk()
            ->assertSee('Revisão')
            ->assertSee('Revisao de teste 20.000 km')
            ->assertSee('175,50');

        $this->get(route('servicos.show', 5))
            ->assertOk()
            ->assertSee('Revisao de teste 20.000 km')
            ->assertSee('175,50');
    }

    public function test_invalid_legacy_session_service_does_not_break_services_page(): void
    {
        $this->withSession([
            'servicos_cadastrados' => [[
                'nome' => 'Revisão',
                'descricao' => 'Serviço antigo',
                'preco' => 100,
            ]],
        ])
            ->get(route('servicos.index'))
            ->assertOk()
            ->assertDontSee('Serviço antigo')
            ->assertSessionHas('servicos_cadastrados', []);
    }
}
