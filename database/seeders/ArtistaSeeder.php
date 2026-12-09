<?php

namespace Database\Seeders;

use App\Models\Artista;
use Illuminate\Database\Seeder;

class ArtistaSeeder extends Seeder
{
    public function run(): void
    {
        Artista::create(['nome' => 'Bruno Mars', 'pais' => 'Havai']);
        Artista::create(['nome' => 'David Carreira', 'pais' => 'Portugal']);
        Artista::create(['nome' => 'Rosalia', 'pais' => null]);
    }
}