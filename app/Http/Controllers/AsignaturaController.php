ç<?php

namespace App\Http\Controllers;

use App\Models\Asignatura;

class AsignaturaController extends Controller
{
    // Método para mostrar listado en vista HTML
    public function index()
    {
        $asignaturas = Asignatura::all();
        return view('asignaturas.index', compact('asignaturas'));
    }

    // Método para mostrar listado en formato JSON
    public function json()
    {
        return Asignatura::all();
    }

    // Método para mostrar listado como texto plano
    public function texto()
    {
        $asignaturas = Asignatura::all();
        return response(implode("\n", $asignaturas->map(fn($a) => "{$a->nombre} ({$a->creditos} créditos)")->toArray()), 200)
               ->header('Content-Type', 'text/plain');
    }
}
