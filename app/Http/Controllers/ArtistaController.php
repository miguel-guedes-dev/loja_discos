<?php

namespace App\Http\Controllers;

use App\Models\Artista;
use Illuminate\View\View;

class ArtistaController extends Controller
{
    public function show(Artista $artista): View
    {
        return view('artistas.show', ['artista' => $artista->load('discos')]);
    }
}