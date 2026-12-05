<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartamentoSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('departamentos')->insert([
            ['nombre' => 'Calidad'],
            ['nombre' => 'Desarrollo'],
            ['nombre' => 'Diseño'],
            ['nombre' => 'Gestión'],
        ]);
    }
}