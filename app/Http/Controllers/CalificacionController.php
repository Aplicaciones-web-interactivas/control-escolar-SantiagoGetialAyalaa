<?php

namespace App\Http\Controllers;

use App\Models\Calificacion;
use App\Models\Inscripcion;
use Illuminate\Http\Request;

class CalificacionController extends Controller
{

    public function index()
    {
        $calificaciones = Calificacion::with('inscripcion.usuario','inscripcion.grupo')->get();

        return view('calificaciones.index', compact('calificaciones'));
    }

    public function create()
    {
        $inscripciones = Inscripcion::with('usuario','grupo')->get();

        return view('calificaciones.create', compact('inscripciones'));
    }

    public function store(Request $request)
    {
        Calificacion::create($request->all());

        return redirect('/calificaciones');
    }

    public function edit($id)
    {
        $calificacion = Calificacion::find($id);
        $inscripciones = Inscripcion::all();

        return view('calificaciones.edit', compact('calificacion','inscripciones'));
    }

    public function update(Request $request,$id)
    {
        $calificacion = Calificacion::find($id);

        $calificacion->update($request->all());

        return redirect('/calificaciones');
    }

    public function destroy($id)
    {
        Calificacion::find($id)->delete();

        return redirect('/calificaciones');
    }

}