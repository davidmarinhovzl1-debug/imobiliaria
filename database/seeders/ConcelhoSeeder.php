<?php

namespace Database\Seeders;

use App\Models\Concelho;
use Illuminate\Database\Seeder;

class ConcelhoSeeder extends Seeder
{
    public function run(): void
    {
        $concelhos = [
            ['nome' => 'Santarém', 'distrito' => 'Santarém'],
            ['nome' => 'Vila Nova de Gaia', 'distrito' => 'Porto'],
            ['nome' => 'Leiria', 'distrito' => 'Leiria'],
            ['nome' => 'Sintra', 'distrito' => 'Lisboa'],
        ];

        foreach ($concelhos as $concelho) {
            Concelho::create($concelho);
        }
    }
}
