<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function registerForm(){
        return view('auth.register');
    }

    public function loginForm(){
        return view('auth.login');
    }

    public function register(Request $request){

        $request->validate([
            'nombre'=>'required',
            'clave_institucional'=>'required|unique:usuarios',
            'contrasena'=>'required',
            'rol'=>'required'
        ]);

        Usuario::create([
            'nombre'=>$request->nombre,
            'clave_institucional'=>$request->clave_institucional,
            'contrasena'=>Hash::make($request->contrasena),
            'rol'=>$request->rol,
            'activo'=>1
        ]);

        return redirect('/login');
    }

    public function login(Request $request){

        $usuario = Usuario::where('clave_institucional',$request->clave_institucional)->first();

        if($usuario && Hash::check($request->contrasena,$usuario->contrasena)){

            session([
                'usuario_id'=>$usuario->id,
                'rol'=>$usuario->rol
            ]);

            if($usuario->rol=='admin'){
                return redirect('/admin');
            }

            if($usuario->rol=='maestro'){
                return redirect('/materias');
            }

            if($usuario->rol=='alumno'){
                return redirect('/alumno');
            }

        }

        return back()->with('error','Credenciales incorrectas');
    }

    public function logout(){

        session()->flush();

        return redirect('/login');
    }

}