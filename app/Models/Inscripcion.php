<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscripcion extends Model
{

    protected $table = 'inscripciones';

    protected $fillable = [
        'grupo_id',
        'usuario_id',
        'fecha_inscripcion'
    ];

}