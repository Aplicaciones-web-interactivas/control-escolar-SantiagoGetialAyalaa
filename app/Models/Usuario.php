<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'clave_institucional',
        'contrasena',
        'rol',
        'activo'
    ];

    protected $hidden = [
        'contrasena'
    ];

    // RELACIONES

    public function horarios()
    {
        return $this->hasMany(Horario::class);
    }

    public function tareas()
    {
        return $this->hasMany(Tarea::class, 'usuario_id');
    }

    public function entregas()
    {
        return $this->hasMany(Entrega::class, 'usuario_id');
    }
}