<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use App\Models\Horario;
use Illuminate\Http\Request;

class GrupoController extends Controller
{

    public function index()
    {
        $grupos = Grupo::with('horario.materia','horario.usuario')->get();
        return view('grupos.index', compact('grupos'));
    }

    public function create()
    {
        $horarios = Horario::with(['materia','usuario'])->get();
        return view('grupos.create', compact('horarios'));
    }

    public function store(Request $request)
    {
        // 🔥 VALIDACIÓN (CLAVE)
        $request->validate([
            'nombre' => 'required',
            'horario_id' => 'required'
        ]);

        Grupo::create([
            'nombre'=>$request->nombre,
            'horario_id'=>$request->horario_id
        ]);

        return redirect('/grupos')
        ->with('success','Grupo creado correctamente');
    }

    public function edit($id)
    {
        $grupo = Grupo::findOrFail($id);
        $horarios = Horario::with(['materia','usuario'])->get();

        return view('grupos.edit', compact('grupo','horarios'));
    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'nombre' => 'required',
            'horario_id' => 'required'
        ]);

        $grupo = Grupo::findOrFail($id);

        $grupo->update([
            'nombre'=>$request->nombre,
            'horario_id'=>$request->horario_id
        ]);

        return redirect('/grupos')
        ->with('success','Grupo actualizado');
    }

    public function destroy($id)
    {
        $grupo = Grupo::findOrFail($id);
        $grupo->delete();

        return redirect('/grupos')
        ->with('success','Grupo eliminado');
    }

}