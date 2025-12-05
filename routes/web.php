<?php

use Illuminate\Support\Facades\Route;
use App\Models\Asignatura;

Route::get('/asignaturas', function () {
    $asignaturas = Asignatura::all();
    return view('asignaturas.index', compact('asignaturas'));
});
