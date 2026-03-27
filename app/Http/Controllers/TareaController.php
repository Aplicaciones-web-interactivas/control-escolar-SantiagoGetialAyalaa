<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\Grupo;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::with('grupo')->get();
        return view('tareas.index', compact('tareas'));
    }

    public function create()
    {
        $grupos = Grupo::all();
        return view('tareas.create', compact('grupos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'grupo_id' => 'required',
            'fecha_entrega' => 'required|date'
        ]);

        Tarea::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'grupo_id' => $request->grupo_id,
            'usuario_id' => session('usuario_id') ?? 1, // fallback por si no hay sesión
            'fecha_entrega' => $request->fecha_entrega
        ]);

        return redirect('/tareas');
    }

    public function verEntregas($id)
    {
        $tarea = Tarea::with('entregas.alumno')->findOrFail($id);
        return view('tareas.entregas', compact('tarea'));
    }
}