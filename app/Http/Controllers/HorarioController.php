<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Materia;
use App\Models\Usuario;
use Illuminate\Http\Request;

class HorarioController extends Controller
{

    public function index()
    {
        $horarios = Horario::with(['materia','usuario'])->get();

        return view('horarios.index', compact('horarios'));
    }

    public function create()
    {
        $materias = Materia::all();
        $usuarios = Usuario::where('rol','maestro')->get();

        return view('horarios.create', compact('materias','usuarios'));
    }

    public function store(Request $request)
    {
        Horario::create($request->all());

        return redirect('/horarios')
        ->with('success','Horario creado correctamente');
    }

    public function edit($id)
    {
        $horario = Horario::find($id);

        $materias = Materia::all();
        $usuarios = Usuario::where('rol','maestro')->get();

        return view('horarios.edit',
        compact('horario','materias','usuarios'));
    }

    public function update(Request $request, $id)
    {
        $horario = Horario::find($id);

        $horario->update([
            'materia_id' => $request->materia_id,
            'usuario_id' => $request->usuario_id,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin' => $request->hora_fin
        ]);

        return redirect('/horarios')
        ->with('success','Horario actualizado');
    }

    public function destroy($id)
    {
        $horario = Horario::find($id);

        $horario->delete();

        return redirect('/horarios')
        ->with('success','Horario eliminado');
    }

}