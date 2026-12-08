<?php

namespace Database\Seeders;

use App\Models\Concelho;
use Illuminate\Database\Seeder;

class ImovelSeeder extends Seeder
{
    public function run(): void
    {
        $imoveis = [
            [
                'Porto',
                'Apartamento T3 de luxo no Fluvial',
                'venda',
                'T3',
                2500000,
                235,
                '2026-12-07',
                'Apartamento de luxo situado no Fluvial, com áreas amplas, acabamentos modernos e excelente luminosidade. Dispõe de quatro casas de banho, garagem, piscina e jardim. Localizado numa zona privilegiada da cidade do Porto.'
            ],
            [
                'Porto',
                'Apartamento T0 em Monte dos Burgos',
                'venda',
                'T0',
                199000,
                43,
                '2026-12-06',
                'Apartamento remodelado, mobilado e equipado, situado no terceiro andar de um edifício com elevador. Inclui lugar de garagem e beneficia da proximidade a transportes, comércio e serviços.'
            ],
            [
                'Porto',
                'Apartamento T0 na Rua do Almada',
                'venda',
                'T0',
                330000,
                64,
                '2026-12-05',
                'Apartamento moderno localizado na Rua do Almada, próximo da Trindade e do centro histórico do Porto. Situado no terceiro andar de um edifício com elevador, apresenta espaços confortáveis e bem aproveitados.'
            ],
            [
                'Porto',
                'Apartamento T1 na Rua de Camões',
                'arrendamento',
                'T1',
                950,
                55,
                '2026-12-04',
                'Apartamento T1 situado na Rua de Camões, numa localização central da cidade do Porto. Encontra-se no terceiro andar de um edifício com elevador, próximo de transportes públicos, comércio e serviços.'
            ],
            [
                'Porto',
                'Apartamento T1 no Campo 24 de Agosto',
                'arrendamento',
                'T1',
                900,
                36,
                '2026-12-03',
                'Apartamento acolhedor situado na zona do Bonfim, próximo do Campo 24 de Agosto. Localizado no rés do chão, oferece uma solução prática para quem pretende viver perto do centro do Porto.'
            ],
            [
                'Vila Nova de Gaia',
                'Apartamento T2 em Pedroso',
                'arrendamento',
                'T2',
                850,
                93,
                '2026-12-02',
                'Apartamento T2 situado na Senhora do Monte, em Pedroso. Dispõe de duas casas de banho, varanda e garagem. Inserido numa zona residencial tranquila, ideal para quem procura conforto e funcionalidade.'
            ],
            [
                'Vila Nova de Gaia',
                'Moradia T5 de luxo em Canidelo',
                'venda',
                'T5',
                1450000,
                296,
                '2026-12-01',
                'Moradia de luxo em Canidelo, distribuída por três pisos, com piscina privada, jardim, garagem, elevador e seis casas de banho. Destaca-se pelas suas áreas generosas, arquitetura contemporânea e vistas para o rio Douro.'
            ],
            [
                'Matosinhos',
                'Apartamento T2 em São Mamede de Infesta',
                'venda',
                'T2',
                320000,
                68,
                '2026-11-30',
                'Apartamento moderno situado na Rua Silva Brinco, no segundo andar de um edifício com elevador. Dispõe de duas casas de banho, garagem e ar condicionado. O condomínio conta com piscina e ginásio.'
            ],
            [
                'Braga',
                'Apartamento T1 em São Victor',
                'arrendamento',
                'T1',
                1000,
                60,
                '2026-11-29',
                'Apartamento T1 situado na Rua da Fábrica, em Braga. Dispõe de garagem, elevador e ar condicionado. Inserido num empreendimento com piscina e ginásio, proporciona conforto e comodidade.'
            ],
            [
                'Matosinhos',
                'Apartamento T3 em Matosinhos Sul',
                'venda',
                'T3',
                765000,
                195,
                '2026-11-28',
                'Apartamento T3 situado em Matosinhos Sul, num edifício de construção recente. Localizado no quarto andar com elevador, dispõe de quatro casas de banho, varanda e garagem dupla. Beneficia da proximidade ao mar, comércio e serviços.'
            ],
        ];

        foreach ($imoveis as [$nome, $titulo, $finalidade, $tipologia, $preco, $area, $data, $descricao]) {
            Concelho::where('nome', $nome)
                ->firstOrFail()
                ->imoveis()
                ->create([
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