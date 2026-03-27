<h1>Editar horario</h1>

<form method="POST" action="/horarios/update/{{$horario->id}}">

@csrf

<label>Materia</label>

<select name="materia_id">

@foreach($materias as $materia)

<option 
value="{{$materia->id}}"
@if($materia->id == $horario->materia_id) selected @endif
>

{{$materia->nombre}}

</option>

@endforeach

</select>

<br><br>

<label>Profesor</label>

<select name="usuario_id">

@foreach($usuarios as $usuario)

<option 
value="{{$usuario->id}}"
@if($usuario->id == $horario->usuario_id) selected @endif
>

{{$usuario->nombre}}

</option>

@endforeach

</select>

<br><br>

<label>Hora inicio</label>

<input 
type="time" 
name="hora_inicio"
value="{{$horario->hora_inicio}}"
>

<br><br>

<label>Hora fin</label>

<input 
type="time"
name="hora_fin"
value="{{$horario->hora_fin}}"
>

<br><br>

<button type="submit">Actualizar</button>

</form>

<br>

<a href="/horarios">Volver</a>