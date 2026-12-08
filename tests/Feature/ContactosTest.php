<?php

namespace Tests\Feature;

use App\Models\Imovel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactosTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_pagina_de_contactos(): void
    {
        $this->get(route('contactos.index'))
            ->assertOk()
            ->assertViewIs('contactos.index')
            ->assertSee(config('aurea.telefone'))
            ->assertSee(config('aurea.email'));
    }

    public function test_contacto_associado_a_imovel(): void
    {
        $imovel = Imovel::firstOrFail();

        $this->get(route('imoveis.show', $imovel))
            ->assertOk()
            ->assertSee(route('contactos.index', ['imovel' => $imovel->id]));

        $this->get(route('contactos.index', ['imovel' => $imovel->id]))
            ->assertOk()
            ->assertViewHas('imovel', fn ($selecionado) => $selecionado->is($imovel));
    }

    public function test_simulacao_de_contacto(): void
    {
        $imovel = Imovel::firstOrFail();

        $this->post(route('contactos.store'), [
            'imovel' => $imovel->id,
            'nome' => 'Nome de teste',
            'email' => 'teste@example.com',
            'mensagem' => 'Pedido demonstrativo.',
        ])->assertRedirect(route('contactos.index', ['imovel' => $imovel->id]))
            ->assertSessionHas('contacto_estado');
    }

    public function test_validacao_do_formulario(): void
    {
        $this->from(route('contactos.index'))
            ->post(route('contactos.store'), [
                'nome' => '',
                'email' => 'invalido',
                'mensagem' => '',
            ])->assertRedirect(route('contactos.index'))
            ->assertSessionHasErrors(['nome', 'email', 'mensagem']);
    }
}
