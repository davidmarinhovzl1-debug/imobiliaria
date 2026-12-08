<?php

namespace Database\Seeders;

use App\Models\Concelho;
use Illuminate\Database\Seeder;

class ConcelhoSeeder extends Seeder
{
    public function run(): void
    {
        $concelhos = [
            ['Porto', 'Porto'],
            ['Vila Nova de Gaia', 'Porto'],
            ['Matosinhos', 'Porto'],
            ['Braga', 'Braga'],
        ];

        foreach ($concelhos as [$nome, $distrito]) {
            Concelho::create([
                'nome' => $nome,
                'distrito' => $distrito,
            ]);
        }
    }
}