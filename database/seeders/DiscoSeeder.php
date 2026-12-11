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
            'titulo' => 'The Romantic',
            'genero' => 'Pop',
            'duracao_minutos' => null,
            'data_lancamento' => '2026-02-27',
            'descricao' => 'Quarto álbum a solo, o primeiro em dez anos',
        ]);
        Disco::create([
            'artista_id' => $artistas['Bruno Mars'],
            'titulo' => 'Doo-Wops & Hooligans',
            'genero' => 'Pop',
            'duracao_minutos' => 35,
            'data_lancamento' => '2010-10-04',
            'descricao' => 'Álbum de estreia, com Grenade e Just the Way you are',
        ]);
        Disco::create([
            'artista_id' => $artistas['Bruno Mars'],
            'titulo' => 'Unorthodox Jukebox',
            'genero' => 'Pop',
            'duracao_minutos' => 35,
            'data_lancamento' => '2012-12-07',
            'descricao' => 'Segundo álbum, com Locked Out of Heaven',
        ]);
        Disco::create([
            'artista_id' => $artistas['Bruno Mars'],
            'titulo' => '24K Magic',
            'genero' => 'R&B',
            'duracao_minutos' => null,
            'data_lancamento' => '2016-11-18',
            'descricao' => 'Terceiro álbum, de inspiração funk e R&B',
        ]);
        Disco::create([
            'artista_id' => $artistas['David Carreira'],
            'titulo' => 'Oyto',
            'genero' => 'Pop',
            'duracao_minutos' => 32,
            'data_lancamento' => '2023-05-19',
            'descricao' => 'Álbum com 11 músicas, lançado quatro anos depois do anterior',
        ]);
        Disco::create([
            'artista_id' => $artistas['David Carreira'],
            'titulo' => '9',
            'genero' => 'Pop',
            'duracao_minutos' => null,
            'data_lancamento' => '2024-05-10',
            'descricao' => 'Álbum que inclui a música Borboleta',
        ]);
        Disco::create([
            'artista_id' => $artistas['Rosalia'],
            'titulo' => 'Los Ángeles',
            'genero' => 'Flamenco',
            'duracao_minutos' => 49,
            'data_lancamento' => '2017-02-10',
            'descricao' => 'Álbum de estreia, gravado com Raul Refree',
        ]);
        Disco::create([
            'artista_id' => $artistas['Rosalia'],
            'titulo' => 'El Mal Querer',
            'genero' => 'Flamenco',
            'duracao_minutos' => null,
            'data_lancamento' => '2018-11-02',
            'descricao' => 'Álbum conceptual sobre uma relação tóxica',
        ]);
        Disco::create([
            'artista_id' => $artistas['Rosalia'],
            'titulo' => 'Motomami',
            'genero' => 'Reggaeton',
            'duracao_minutos' => 42,
            'data_lancamento' => '2022-03-18',
            'descricao' => 'Terceiro álbum, de pop experimental e reggaeton alternativo',
        ]);
        Disco::create([
            'artista_id' => $artistas['Rosalia'],
            'titulo' => 'Lux',
            'genero' => 'Pop',
            'duracao_minutos' => null,
            'data_lancamento' => '2025-11-07',
            'descricao' => 'Quarto álbum de estúdio',
        ]);
    }
}