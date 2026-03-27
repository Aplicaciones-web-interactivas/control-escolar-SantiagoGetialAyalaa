<h1>Editar grupo</h1>

<form method="POST" action="/grupos/update/{{$grupo->id}}">

@csrf

<label>Nombre del grupo</label>

<input type="text" name="nombre" value="{{$grupo->nombre}}">

<br><br>

<label>Horario</label>

<select name="horario_id">

@foreach($horarios as $horario)

<option value="{{$horario->id}}"
@if($horario->id == $grupo->horario_id) selected @endif>

{{$horario->materia->nombre}} -
{{$horario->usuario->nombre}}
({{$horario->hora_inicio}} - {{$horario->hora_fin}})

</option>

@endforeach

</select>

<br><br>

<button type="submit">Actualizar</button>

</form>

<br>

<a href="/grupos">Volver</a>