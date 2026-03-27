<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tareas';

    protected $fillable = [
        'titulo',
        'descripcion',
        'grupo_id',
        'usuario_id',
        'fecha_entrega'
    ];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class);
    }

    public function maestro()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function entregas()
    {
        return $this->hasMany(Entrega::class);
    }
}