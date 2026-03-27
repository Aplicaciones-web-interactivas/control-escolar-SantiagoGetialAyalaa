<h1>Crear inscripción</h1>

<form method="POST" action="/inscripciones/store">
@csrf

Alumno

<select name="usuario_id">
@foreach($alumnos as $a)
<option value="{{$a->id}}">{{$a->nombre}}</option>
@endforeach
</select>

Grupo

<select name="grupo_id">
@foreach($grupos as $g)
<option value="{{$g->id}}">
{{$g->nombre}} - {{$g->horario->materia->nombre}}
</option>
@endforeach
</select>

<button>Guardar</button>

</form>