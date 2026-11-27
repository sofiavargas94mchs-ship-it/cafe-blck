<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    // Método que atiende la página de inicio
    public function index(): View
    {
        // Prueba real de conexión: preguntamos a MySQL cómo se llama la base
        $baseDatos = DB::selectOne('SELECT DATABASE() AS nombre')->nombre;

        // Enviamos datos a la vista con compact()
        return view('home', compact('baseDatos'));
    }
}