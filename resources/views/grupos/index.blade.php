<h1>Grupos</h1>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<a href="/grupos/create">Crear grupo</a>

<table border="1">

<tr>
<th>Nombre</th>
<th>Materia</th>
<th>Profesor</th>
<th>Horario</th>
<th>Acciones</th>
</tr>

@foreach($grupos as $grupo)

<tr>

<td>{{$grupo->nombre}}</td>

<td>{{$grupo->horario->materia->nombre}}</td>

<td>{{$grupo->horario->usuario->nombre}}</td>

<td>
{{$grupo->horario->hora_inicio}} -
{{$grupo->horario->hora_fin}}
</td>

<td>

<a href="/grupos/edit/{{$grupo->id}}">Editar</a>

<a href="/grupos/delete/{{$grupo->id}}">Eliminar</a>

</td>

</tr>

@endforeach

</table>