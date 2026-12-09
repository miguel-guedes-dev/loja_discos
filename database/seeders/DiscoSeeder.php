<?php

namespace Database\Seeders;

use App\Models\Artista;
use App\Models\Disco;
use Illuminate\Database\Seeder;

class DiscoSeeder extends Seeder
{
    public function run(): void
    {
        $artistas = Artista::pluck('id', 'nome');

        Disco::create([
            'artista_id' => $artistas['Bruno Mars'],
            'titulo' => 'Thats what i like',
            'genero' => 'Pop',
            'duracao_minutos' => 3,
            'data_lancamento' => '2017-06-14',
            'descricao' => 'Morangos champanhe',
        ]);
    }
}