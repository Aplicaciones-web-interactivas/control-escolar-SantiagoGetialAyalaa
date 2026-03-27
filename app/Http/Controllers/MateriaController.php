<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materia;

class MateriaController extends Controller
{

    public function index(){

        $materias = Materia::all();

        return view('materias.index', compact('materias'));
    }

    public function create(){

        return view('materias.create');
    }

    public function store(Request $request){

        Materia::create([
            'nombre' => $request->nombre,
            'clave' => $request->clave
        ]);

        return redirect('/materias');
    }

    public function edit($id){

        $materia = Materia::find($id);

        return view('materias.edit', compact('materia'));
    }

    public function update(Request $request,$id){

        $materia = Materia::find($id);

        $materia->update([
            'nombre'=>$request->nombre,
            'clave'=>$request->clave
        ]);

        return redirect('/materias');
    }

    public function destroy($id){

        Materia::destroy($id);

        return redirect('/materias');
    }

}