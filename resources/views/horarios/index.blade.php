<h1>Horarios</h1>

<a href="/horarios/create">Crear horario</a>

<table border="1">

<tr>
<th>Materia</th>
<th>Profesor</th>
<th>Inicio</th>
<th>Fin</th>
<th>Acciones</th>
</tr>

@foreach($horarios as $horario)

<tr>

<td>{{$horario->materia->nombre}}</td>

<td>{{$horario->usuario->nombre}}</td>

<td>{{$horario->hora_inicio}}</td>

<td>{{$horario->hora_fin}}</td>

<td>

<a href="/horarios/edit/{{$horario->id}}">Editar</a>

<a href="/horarios/delete/{{$horario->id}}">Eliminar</a>

</td>

</tr>

@endforeach

</table>