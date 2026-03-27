<?php

namespace App\Http\Controllers;

use App\Models\Entrega;
use App\Models\Tarea;
use Illuminate\Http\Request;

class EntregaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::with('grupo')->get();
        return view('entregas.index', compact('tareas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tarea_id' => 'required',
            'archivo' => 'required|file|mimes:pdf|max:2048'
        ]);

        $existe = Entrega::where('tarea_id', $request->tarea_id)
                        ->where('usuario_id', session('usuario_id') ?? 1)
                        ->first();

        if ($existe) {
            return back()->with('error', 'Ya entregaste esta tarea');
        }

        $archivo = $request->file('archivo');
        $ruta = $archivo->store('entregas', 'public');

        Entrega::create([
            'tarea_id' => $request->tarea_id,
            'usuario_id' => session('usuario_id') ?? 1,
            'archivo' => $ruta
        ]);

        return back()->with('success', 'Tarea entregada');
    }
}