<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\Grupo;
use App\Models\Usuario;
use Illuminate\Http\Request;

class InscripcionController extends Controller
{

    public function index()
    {
        $inscripciones = Inscripcion::with('grupo.horario.materia','usuario')->get();

        return view('inscripciones.index', compact('inscripciones'));
    }

    public function create()
    {
        $grupos = Grupo::with('horario.materia')->get();
        $alumnos = Usuario::where('rol','alumno')->get();

        return view('inscripciones.create', compact('grupos','alumnos'));
    }

    public function store(Request $request)
    {
        Inscripcion::create([
            'grupo_id'=>$request->grupo_id,
            'usuario_id'=>$request->usuario_id,
            'fecha_inscripcion'=>now()
        ]);

        return redirect('/inscripciones');
    }

    public function edit($id)
    {
        $inscripcion = Inscripcion::find($id);
        $grupos = Grupo::all();
        $alumnos = Usuario::where('rol','alumno')->get();

        return view('inscripciones.edit', compact('inscripcion','grupos','alumnos'));
    }

    public function update(Request $request,$id)
    {
        $inscripcion = Inscripcion::find($id);

        $inscripcion->update([
            'grupo_id'=>$request->grupo_id,
            'usuario_id'=>$request->usuario_id
        ]);

        return redirect('/inscripciones');
    }

    public function destroy($id)
    {
        Inscripcion::find($id)->delete();

        return redirect('/inscripciones');
    }

}