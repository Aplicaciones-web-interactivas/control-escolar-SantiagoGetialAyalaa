<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\CalificacionController;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\EntregaController;

Route::get('/',function(){
    return redirect('/login');
});

/* AUTENTICACIÓN */

Route::get('/login',[AuthController::class,'loginForm']);
Route::post('/login',[AuthController::class,'login']);

Route::get('/register',[AuthController::class,'registerForm']);
Route::post('/register',[AuthController::class,'register']);

Route::get('/logout',[AuthController::class,'logout']);

/* PANELES */

Route::get('/admin',function(){
    return "Panel administrador";
});

Route::get('/maestro',function(){
    return "Panel maestro";
});

Route::get('/alumno',function(){
    return "Panel alumno";
});

/* MATERIAS */

Route::get('/materias',[MateriaController::class,'index']);
Route::get('/materias/create',[MateriaController::class,'create']);
Route::post('/materias/store',[MateriaController::class,'store']);
Route::get('/materias/edit/{id}',[MateriaController::class,'edit']);
Route::post('/materias/update/{id}',[MateriaController::class,'update']);
Route::get('/materias/delete/{id}',[MateriaController::class,'destroy']);

/* HORARIOS */

Route::get('/horarios',[HorarioController::class,'index']);
Route::get('/horarios/create',[HorarioController::class,'create']);
Route::post('/horarios/store',[HorarioController::class,'store']);
Route::get('/horarios/edit/{id}',[HorarioController::class,'edit']);
Route::post('/horarios/update/{id}',[HorarioController::class,'update']);
Route::get('/horarios/delete/{id}',[HorarioController::class,'destroy']);

/* GRUPOS */

Route::get('/grupos',[GrupoController::class,'index']);
Route::get('/grupos/create',[GrupoController::class,'create']);
Route::post('/grupos/store',[GrupoController::class,'store']);
Route::get('/grupos/edit/{id}',[GrupoController::class,'edit']);
Route::post('/grupos/update/{id}',[GrupoController::class,'update']);
Route::get('/grupos/delete/{id}',[GrupoController::class,'destroy']);

/* inscripciones */

Route::get('/inscripciones',[InscripcionController::class,'index']);
Route::get('/inscripciones/create',[InscripcionController::class,'create']);
Route::post('/inscripciones/store',[InscripcionController::class,'store']);
Route::get('/inscripciones/edit/{id}',[InscripcionController::class,'edit']);
Route::post('/inscripciones/update/{id}',[InscripcionController::class,'update']);
Route::get('/inscripciones/delete/{id}',[InscripcionController::class,'destroy']);



/* calificaciones */

Route::get('/calificaciones',[CalificacionController::class,'index']);
Route::get('/calificaciones/create',[CalificacionController::class,'create']);
Route::post('/calificaciones/store',[CalificacionController::class,'store']);
Route::get('/calificaciones/edit/{id}',[CalificacionController::class,'edit']);
Route::post('/calificaciones/update/{id}',[CalificacionController::class,'update']);
Route::get('/calificaciones/delete/{id}',[CalificacionController::class,'destroy']);

// TAREAS (MAESTRO)
Route::get('/tareas', [TareaController::class, 'index']);
Route::get('/tareas/create', [TareaController::class, 'create']);
Route::post('/tareas/store', [TareaController::class, 'store']);
Route::get('/tareas/{id}/entregas', [TareaController::class, 'verEntregas']);

// ENTREGAS (ALUMNO)
Route::get('/entregas', [EntregaController::class, 'index']);
Route::post('/entregas/store', [EntregaController::class, 'store']);