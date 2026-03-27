<h1>Crear calificación</h1>

<form method="POST" action="/calificaciones/store">
@csrf

Inscripción

<select name="inscripcion_id">

@foreach($inscripciones as $i)

<option value="{{$i->id}}">
{{$i->usuario->nombre}} - {{$i->grupo->nombre}}
</option>

@endforeach

</select>

Nota

<input type="number" name="calificacion">

Observaciones

<input type="text" name="observaciones">

<button>Guardar</button>

</form>