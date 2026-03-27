<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{
    // 🔥 ESTE ES EL CAMBIO CLAVE
    protected $table = 'inscripciones';

    protected $fillable = [
        'grupo_id',
        'usuario_id',
        'fecha_inscripcion'
    ];

    public function grupo()
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}