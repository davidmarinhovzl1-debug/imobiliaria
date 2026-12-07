<?php

namespace Database\Seeders;

use App\Models\Concelho;
use Illuminate\Database\Seeder;

class ImovelSeeder extends Seeder
{
    public function run(): void
    {
        // concelho, título, finalidade, tipologia, preço, área, data, descrição
        $imoveis = [
            ['Santarém', 'Apartamento no centro histórico', 'venda', 'T2', 145000, 85, '2026-10-02', 'Apartamento remodelado, a poucos minutos a pé das Portas do Sol. Cozinha equipada e muita luz natural.'],
            ['Santarém', 'Estúdio perto do politécnico', 'arrendamento', 'T0', 420, 32, '2026-11-12', 'Estúdio mobilado, ideal para estudantes, com transportes à porta.'],
            ['Santarém', 'Terreno para construção', 'venda', null, 48000, 600, '2026-09-18', 'Terreno plano com acesso por estrada alcatroada e ligações de água e luz próximas.'],
            ['Vila Nova de Gaia', 'Apartamento com vista para o Douro', 'venda', 'T3', 365000, 130, '2026-11-01', 'Varanda ampla com vista para o rio, dois lugares de garagem e arrecadação.'],
            ['Vila Nova de Gaia', 'T1 junto ao metro', 'arrendamento', 'T1', 750, 55, '2026-11-20', 'Apartamento recente, com elevador, a cinco minutos da estação de metro.'],
            ['Vila Nova de Gaia', 'Moradia perto da praia', 'venda', 'T4', 480000, 210, '2026-08-27', 'Moradia com jardim e churrasqueira, numa zona sossegada perto do mar.'],
            ['Leiria', 'Apartamento junto ao castelo', 'arrendamento', 'T2', 680, 90, '2026-10-15', 'Apartamento com dois quartos, roupeiros embutidos e aquecimento central.'],
            ['Leiria', 'Moradia geminada com quintal', 'venda', 'T3', 235000, 160, '2026-11-05', 'Moradia de dois pisos com quintal, garagem e painéis solares.'],
            ['Sintra', 'Quinta com casa rústica', 'venda', 'T5', 690000, 320, '2026-07-30', 'Casa em pedra rodeada de árvores de fruto, com poço e anexos.'],
            ['Sintra', 'T2 perto da estação', 'arrendamento', 'T2', 950, 78, '2026-11-25', 'Apartamento com ligação direta de comboio a Lisboa e estacionamento na rua.'],
            ['Sintra', 'Loja em rua comercial', 'arrendamento', null, 1200, 95, '2026-10-22', 'Loja com montra larga, casa de banho e pequeno armazém nas traseiras.'],
        ];

        foreach ($imoveis as [$nome, $titulo, $finalidade, $tipologia, $preco, $area, $data, $descricao]) {
            Concelho::where('nome', $nome)->firstOrFail()->imoveis()->create([
                'titulo' => $titulo,
                'finalidade' => $finalidade,
                'tipologia' => $tipologia,
                'preco' => $preco,
                'area' => $area,
                'data_publicacao' => $data,
                'descricao' => $descricao,
            ]);
        }
    }
}
