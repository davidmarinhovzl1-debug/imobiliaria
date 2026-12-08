<?php

namespace Tests\Feature;

use App\Models\Concelho;
use App\Models\Imovel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImobiliariaTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_listagem_de_imoveis(): void
    {
        $this->get(route('imoveis.index'))
            ->assertOk()
            ->assertViewIs('imoveis.index')
            ->assertViewHas('imoveis', fn ($imoveis) =>
                $imoveis->count() === 10
            );
    }

    public function test_filtro_de_venda(): void
    {
        $this->get(route('imoveis.index', ['finalidade' => 'venda']))
            ->assertOk()
            ->assertViewHas('imoveis', fn ($imoveis) =>
                $imoveis->count() === 6 &&
                $imoveis->every(fn ($imovel) => $imovel->finalidade === 'venda')
            );
    }

    public function test_filtro_de_arrendamento(): void
    {
        $this->get(route('imoveis.index', ['finalidade' => 'arrendamento']))
            ->assertOk()
            ->assertViewHas('imoveis', fn ($imoveis) =>
                $imoveis->count() === 4 &&
                $imoveis->every(fn ($imovel) => $imovel->finalidade === 'arrendamento')
            );
    }

    public function test_filtro_por_concelho(): void
    {
        $porto = Concelho::where('nome', 'Porto')->firstOrFail();

        $this->get(route('imoveis.index', ['concelho' => $porto->id]))
            ->assertOk()
            ->assertViewHas('imoveis', fn ($imoveis) =>
                $imoveis->count() === 5 &&
                $imoveis->every(fn ($imovel) => $imovel->concelho_id === $porto->id)
            );
    }

    public function test_filtros_combinados(): void
    {
        $porto = Concelho::where('nome', 'Porto')->firstOrFail();

        $this->get(route('imoveis.index', [
            'finalidade' => 'venda',
            'concelho' => $porto->id,
        ]))
            ->assertOk()
            ->assertViewHas('imoveis', fn ($imoveis) =>
                $imoveis->count() === 3 &&
                $imoveis->every(fn ($imovel) =>
                    $imovel->finalidade === 'venda' &&
                    $imovel->concelho_id === $porto->id
                )
            );
    }

    public function test_detalhe_de_imovel(): void
    {
        $imovel = Imovel::firstOrFail();

        $this->get(route('imoveis.show', $imovel))
            ->assertOk()
            ->assertViewIs('imoveis.show')
            ->assertSee($imovel->titulo)
            ->assertSee($imovel->descricao);
    }

    public function test_concelhos_e_respetivos_imoveis(): void
    {
        $porto = Concelho::where('nome', 'Porto')->firstOrFail();

        $this->get(route('concelhos.index'))
            ->assertOk()
            ->assertViewHas('concelhos', fn ($concelhos) =>
                $concelhos->count() === 4
            );

        $this->get(route('concelhos.show', $porto))
            ->assertOk()
            ->assertViewIs('concelhos.show')
            ->assertViewHas('concelho', fn ($concelho) =>
                $concelho->id === $porto->id &&
                $concelho->imoveis->count() === 5
            );
    }

    public function test_registos_inexistentes(): void
    {
        $this->get(route('imoveis.show', 9999))
            ->assertNotFound();

        $this->get(route('concelhos.show', 9999))
            ->assertNotFound();
    }

    public function test_endereco_inexistente(): void
    {
        $this->get('/pagina-inexistente')
            ->assertNotFound();
    }

    public function test_listagem_sem_resultados(): void
    {
        $braga = Concelho::where('nome', 'Braga')->firstOrFail();

        $this->get(route('imoveis.index', [
            'finalidade' => 'venda',
            'concelho' => $braga->id,
        ]))
            ->assertOk()
            ->assertViewHas('imoveis', fn ($imoveis) =>
                $imoveis->isEmpty()
            );
    }
}