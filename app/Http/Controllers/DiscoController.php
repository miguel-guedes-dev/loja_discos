<?php

namespace App\Http\Controllers;

use App\Models\Disco;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiscoController extends Controller
{
    public function index(Request $request): View
    {
        $genero = $request->query('genero');

        $discos = Disco::with('artista')
            ->when($genero, fn($consulta) => $consulta->where('genero', $genero))
            ->orderBy('titulo')
            ->get();

        return view('discos.index', [
            'discos' => $discos,
            'genero' => $genero,
            'generos' => Disco::orderBy('genero')->distinct()->pluck('genero'),
        ]);
    }

    public function show(Disco $disco): View
    {
        return view('discos.show', ['disco' => $disco->load('artista')]);
    }
}
